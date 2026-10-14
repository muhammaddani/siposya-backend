<?php

namespace App\Services;

use App\Models\EvaluasiMpasiBalita;

class EvaluasiMpasiBalitaService
{
    /**
     * Get all MPASI evaluations for a specific balita.
     */
    public function getEvaluasiByBalitaId(int $balitaId, $user)
    {
        $evaluasi = EvaluasiMpasiBalita::where('balita_id', $balitaId)
            ->orderBy('tanggal_monitoring', 'desc')
            ->get();

        $role = $user->role;
        $isAhliGizi = in_array($role, ['petugas_gizi', 'koordinator_gizi']);
        $userId = $user->id;

        $evaluasi->transform(function ($item) use ($role, $isAhliGizi, $userId) {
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
                        if ($jadwal && $jadwal->petugas()->where('users.id', $userId)->exists()) {
                            $canEdit = true;
                            $canDelete = true;
                        }
                    }
                }
            } else {
                $kunjungan = \App\Models\KunjunganBalita::where('balita_id', $item->balita_id)
                    ->whereDate('tgl_kunjungan', $item->tanggal_monitoring)
                    ->first();
                $isSweeping = $kunjungan && $kunjungan->jenis_kunjungan === 'kunjungan_rumah';

                if ($isAhliGizi) {
                    $canEdit = true;
                    $canDelete = true;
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
        $tanggalMonitoring = $data['tanggal_monitoring'] ?? now()->toDateString();
        $this->checkStoreAccess($data['balita_id'], $tanggalMonitoring, $user);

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

    private function checkStoreAccess($balitaId, $tanggalMonitoring, $user)
    {
        $role = $user->role;
        $kunjungan = \App\Models\KunjunganBalita::where('balita_id', $balitaId)
            ->whereDate('tgl_kunjungan', $tanggalMonitoring)
            ->first();
            
        $isSweeping = $kunjungan && $kunjungan->jenis_kunjungan === 'kunjungan_rumah';
        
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
            $kunjungan = \App\Models\KunjunganBalita::where('balita_id', $evaluasi->balita_id)
                ->whereDate('tgl_kunjungan', $evaluasi->tanggal_monitoring)
                ->first();
                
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
            abort(403, 'Akses ditolak. Hak menghapus rekam medis MPASI secara permanen HANYA dimiliki oleh Ahli Gizi.');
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
