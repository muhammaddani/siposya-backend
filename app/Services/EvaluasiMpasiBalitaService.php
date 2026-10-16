<?php

namespace App\Services;

use App\Models\EvaluasiMpasiBalita;
use App\Models\JadwalMonitoringMpasi;
use App\Models\KunjunganBalita;
use Carbon\Carbon;

class EvaluasiMpasiBalitaService
{
    /**
     * Get all MPASI evaluations for a specific balita.
     */
    public function getEvaluasiByBalitaId(int $balitaId, $user)
    {
        // Eager load: accessor umur_bulan/nik_balita (balita) dan hak edit (jadwal MPASI, petugas,
        // posyandu sesi) sebelumnya me-lazy-load per baris (BE1#12).
        $evaluasi = EvaluasiMpasiBalita::where('balita_id', $balitaId)
            ->with([
                'balita',
                'jadwalMpasi' => fn ($q) => $q->withoutGlobalScopes()->with([
                    'petugas:'.\App\Models\User::KOLOM_PUBLIK,
                    'jadwalPosyandu' => fn ($j) => $j->withoutGlobalScopes()->select('id', 'posyandu_id', 'tanggal_sesi'),
                ]),
            ])
            ->orderBy('tanggal_monitoring', 'desc')
            ->get();
        $penugasan = []; // posyandu_id => bool, dicek sekali per posyandu

        $role = $user->role;
        $isAhliGizi = in_array($role, ['petugas_gizi', 'koordinator_gizi']);
        $userId = $user->id;

        $evaluasi->transform(function ($item) use ($role, $isAhliGizi, $userId, $user, &$penugasan) {
            $isToday = \Carbon\Carbon::parse($item->tanggal_monitoring)->isToday();
            $canEdit = false;
            $canDelete = false;

            if (!$isToday) {
                if ($isAhliGizi) {
                    if ($role === 'koordinator_gizi') {
                        $canEdit = true;
                        $canDelete = true;
                    } else if ($role === 'petugas_gizi') {
                        $jadwal = $item->jadwalMpasi;
                        if ($jadwal && $jadwal->petugas->contains('id', $userId)) {
                            $canEdit = true;
                            $canDelete = true;
                        }
                    }
                }
            } else {
                $kunjungan = $item->kunjunganTerkait();
                $isSweeping = $kunjungan && $kunjungan->jenis_kunjungan === 'kunjungan_rumah';

                if ($isAhliGizi) {
                    // Sama dengan cek simpan di controller: petugas gizi harus bertugas bulan ini
                    // di posyandu pemilik evaluasi; koordinator gizi bebas.
                    $pemilik = $item->posyanduPemilikId();
                    if ($pemilik && ! array_key_exists($pemilik, $penugasan)) {
                        $penugasan[$pemilik] = $user->ditugaskanDiPosyandu($pemilik);
                    }
                    $boleh = $role === 'koordinator_gizi' || ($pemilik && $penugasan[$pemilik]);
                    $canEdit = $boleh;
                    $canDelete = $boleh;
                } else {
                    if ($isSweeping) {
                        if (in_array($role, ['kader', 'bidan', 'nakes'])) {
                            $canEdit = true;
                        }
                    } else {
                        if ($role === 'kader') {
                            $canEdit = true;
                        }
                    }
                }
            }

            $item->can_edit = $canEdit;
            $item->can_delete = $canDelete;
            return $item;
        });

        return $evaluasi;
    }

    /**
     * Store a newly created MPASI evaluation.
     */
    public function storeEvaluasi(array $data, $user): EvaluasiMpasiBalita
    {
        $kunjungan = $this->kunjunganUntukEvaluasiBaru($data);
        $this->checkStoreAccess($kunjungan, $user);
        $this->pastikanSudahDiLangkah5($kunjungan);

        $data['created_by'] = $user->id;

        return EvaluasiMpasiBalita::create($data);
    }

    /**
     * Update an existing MPASI evaluation.
     */
    public function updateEvaluasi(EvaluasiMpasiBalita $evaluasi, array $data, $user): EvaluasiMpasiBalita
    {
        $this->checkUpdateAccess($evaluasi, $user);

        $data['updated_by'] = $user->id;
        $evaluasi->update($data);

        return $evaluasi;
    }

    /**
     * Delete an MPASI evaluation.
     */
    public function deleteEvaluasi(EvaluasiMpasiBalita $evaluasi, $user): void
    {
        $this->checkDestroyAccess($evaluasi, $user);
        $evaluasi->delete();
    }

    /**
     * Evaluasi baru harus terikat pada kunjungan nyata HARI INI di sesi jadwal MPASI-nya.
     * Tautan jadwal MPASI menentukan laporan per posyandu dan hak revisi petugas gizi, jadi tidak
     * boleh menunjuk sesi posyandu lain; dan tanpa kunjungan, evaluasi bisa "dimundurkan"
     * (backdate) lalu langsung terkunci sebagai riwayat.
     */
    private function kunjunganUntukEvaluasiBaru(array $data): KunjunganBalita
    {
        $tanggal = Carbon::parse($data['tanggal_monitoring']);
        if (! $tanggal->isToday()) {
            abort(422, 'Evaluasi MPASI baru hanya dapat dicatat pada hari kunjungan (hari ini). Evaluasi untuk tanggal lampau tidak dapat dibuat.');
        }

        $jadwalPosyanduId = JadwalMonitoringMpasi::withoutGlobalScopes()->whereKey($data['jadwal_mpasi_id'])->value('jadwal_posyandu_id');
        $kunjungan = EvaluasiMpasiBalita::kunjunganUntuk((int) $data['balita_id'], $jadwalPosyanduId, $tanggal);

        if (! $kunjungan) {
            abort(422, 'Evaluasi MPASI harus dicatat pada kunjungan balita di sesi jadwal MPASI ini. Balita belum tercatat hadir di sesi tersebut atau belum dikunjungi (sweeping) hari ini.');
        }

        if ($kunjungan->status_pelayanan === 'mangkir') {
            abort(422, 'Balita tercatat tidak hadir (mangkir) di sesi ini. Mulai sweeping (kunjungan rumah) terlebih dahulu sebelum mengisi evaluasi MPASI.');
        }

        return $kunjungan;
    }

    /**
     * Evaluasi dicatat di Langkah 5: kunjungan sesi sudah sampai antrean Langkah 5 (atau selesai);
     * kunjungan rumah sudah diukur (tanggal kunjungan rumah = tanggal pengukuran pertama). Dulu
     * kunjungan di Langkah 2-3 diterima: bila kemudian dibatalkan/mangkir, evaluasinya tertinggal,
     * terekspor, dan memakai jatah triwulan anak itu.
     */
    private function pastikanSudahDiLangkah5(KunjunganBalita $kunjungan): void
    {
        $sudah = $kunjungan->jenis_kunjungan === 'kunjungan_rumah'
            ? (bool) $kunjungan->kader_pengukur_id
            : in_array($kunjungan->status_pelayanan, ['antri_meja_5', 'selesai'], true);
        if (! $sudah) {
            abort(422, $kunjungan->jenis_kunjungan === 'kunjungan_rumah'
                ? 'Isi pengukuran (Langkah 2) kunjungan rumah ini terlebih dahulu sebelum evaluasi MPASI.'
                : 'Evaluasi MPASI dicatat di Langkah 5. Selesaikan langkah sebelumnya terlebih dahulu.');
        }
    }

    private function checkStoreAccess(KunjunganBalita $kunjungan, $user)
    {
        $role = $user->role;
        $isSweeping = $kunjungan->jenis_kunjungan === 'kunjungan_rumah';

        if ($isSweeping) {
            if (!in_array($role, ['kader', 'bidan', 'nakes'])) {
                abort(403, 'Akses ditolak. Saat sweeping, form awal MPASI hanya boleh diisi oleh Kader, Bidan, atau Nakes.');
            }
        } else {
            if ($role !== 'kader') {
                abort(403, 'Akses ditolak. Saat sesi Posyandu, form awal MPASI hanya boleh diisi oleh Kader.');
            }
        }
    }

    private function checkUpdateAccess(EvaluasiMpasiBalita $evaluasi, $user)
    {
        $role = $user->role;
        $isAhliGizi = in_array($role, ['petugas_gizi', 'koordinator_gizi']);
        $isToday = \Carbon\Carbon::parse($evaluasi->tanggal_monitoring)->isToday();

        if (!$isToday) {
            if (!$isAhliGizi) {
                abort(403, 'Data riwayat MPASI terkunci. Revisi histori HANYA boleh dilakukan oleh Petugas Gizi atau Koordinator Gizi.');
            }
            if ($role === 'petugas_gizi') {
                $jadwal = $evaluasi->jadwalMpasi;
                if (!$jadwal || !$jadwal->petugas()->where('users.id', $user->id)->exists()) {
                    abort(403, 'Akses ditolak. Anda tidak dapat merevisi riwayat MPASI karena Anda bukan petugas yang ditugaskan pada jadwal tersebut.');
                }
            }
        } else {
            $kunjungan = $evaluasi->kunjunganTerkait();
            $isSweeping = $kunjungan && $kunjungan->jenis_kunjungan === 'kunjungan_rumah';

            if (!$isAhliGizi) {
                if ($isSweeping) {
                    if (!in_array($role, ['kader', 'bidan', 'nakes'])) {
                        abort(403, 'Hanya Kader, Bidan, Nakes, atau Petugas Gizi yang dapat mengedit data MPASI saat sweeping.');
                    }
                } else {
                    if ($role !== 'kader') {
                        abort(403, 'Hanya Kader (pembuat input) atau Petugas Gizi (pengawas) yang dapat mengedit data MPASI saat sesi Posyandu.');
                    }
                }
            }
        }
    }

    private function checkDestroyAccess(EvaluasiMpasiBalita $evaluasi, $user)
    {
        $role = $user->role;
        $isAhliGizi = in_array($role, ['petugas_gizi', 'koordinator_gizi']);

        if (!$isAhliGizi) {
            abort(403, 'Akses ditolak. Hak menghapus rekam medis MPASI HANYA dimiliki oleh Ahli Gizi.');
        }

        if ($role === 'petugas_gizi') {
            $isToday = \Carbon\Carbon::parse($evaluasi->tanggal_monitoring)->isToday();
            if (!$isToday) {
                $jadwal = $evaluasi->jadwalMpasi;
                if (!$jadwal || !$jadwal->petugas()->where('users.id', $user->id)->exists()) {
                    abort(403, 'Akses ditolak. Anda tidak dapat menghapus riwayat MPASI karena Anda bukan petugas yang ditugaskan pada jadwal tersebut.');
                }
            }
        }
    }
}
