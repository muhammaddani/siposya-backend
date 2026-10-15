<?php

namespace App\Services;

use App\Models\User;
use App\Models\IbuHamil;
use App\Models\Kehamilan;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class IbuHamilService
{
    /**
     * Dapatkan daftar sasaran Ibu Hamil dengan paginasi
     */
    public function getPaginatedIbuHamil(array $filters, $user, int $perPage = 15): LengthAwarePaginator
    {
        $query = IbuHamil::with(['nagari', 'posyandu', 'kehamilanAktif', 'kehamilanTerbaru']);

        $posyanduIds = [];
        // Isolasi Data: Non-Admin/Koordinator hanya melihat bumil di Posyandu yang mereka pegang
        if (! in_array($user->role, ['kepala_puskesmas', 'admin', 'koordinator_imunisasi', 'koordinator_gizi', 'nakes', 'petugas_gizi'])) {
            $posyanduIds = $user->posyandus->pluck('id')->toArray();
            $query->whereIn('posyandu_id', $posyanduIds);
        }

        // Filter berdasarkan Posyandu spesifik
        if (isset($filters['posyandu_id']) && ! empty($filters['posyandu_id'])) {
            $query->where('posyandu_id', $filters['posyandu_id']);
        }

        if (isset($filters['search']) && ! empty($filters['search'])) {
            $search = $filters['search'];
            $like = \Illuminate\Support\Facades\DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $like) {
                $q->where('nama_ibu', $like, "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('nik_suami', 'like', "%{$search}%")
                    ->orWhere('nama_suami', $like, "%{$search}%");
            });
        }

        // Pengurutan
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = ['nama_ibu', 'nik', 'nama_suami', 'created_at'];
        $allowedDirs = ['asc', 'desc'];

        if (in_array($sortDir, $allowedDirs)) {
            if ($sortBy === 'kehamilan_ke') {
                $query->orderBy(
                    Kehamilan::select('kehamilan_ke')
                        ->whereColumn('ibu_hamils.id', 'kehamilans.ibu_hamil_id')
                        ->where('status', 'aktif')
                        ->take(1),
                    $sortDir
                );
            } elseif ($sortBy === 'hpht') {
                $query->orderBy(
                    Kehamilan::select('hpht')
                        ->whereColumn('ibu_hamils.id', 'kehamilans.ibu_hamil_id')
                        ->where('status', 'aktif')
                        ->take(1),
                    $sortDir
                );
            } elseif (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortDir);
            } else {
                $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }

    /**
     * Mendaftarkan ibu hamil baru beserta kehamilan aktif pertama
     */
    public function storeIbuHamil(array $data, int $userId): IbuHamil
    {
        $data['created_by'] = $userId;

        try {
            DB::beginTransaction();

            // 1. Simpan Biodata Ibu
            $ibuHamilData = Arr::except($data, [
                'kehamilan_ke',
                'berat_badan_sebelum_hamil',
                'lila_baseline',
                'hpht_pendaftaran',
                'kepemilikan_buku_kia',
                'jarak_tahun',
                'jarak_bulan',
            ]);

            // Cek apakah ada data di tong sampah (soft deleted) dengan NIK yang sama
            $trashedBumil = IbuHamil::onlyTrashed()->where('nik', $data['nik'])->first();

            if ($trashedBumil) {
                // Restore dan perbarui data lama
                $trashedBumil->restore();
                $trashedBumil->update($ibuHamilData);
                $bumil = $trashedBumil;
            } else {
                $bumil = IbuHamil::create($ibuHamilData);
            }

            // 2. Buat Episode Kehamilan Aktif Pertama
            $bumil->kehamilans()->create([
                'kehamilan_ke' => $data['kehamilan_ke'],
                'jarak_tahun' => $data['jarak_tahun'] ?? null,
                'jarak_bulan' => $data['jarak_bulan'] ?? null,
                // Opsional di StoreIbuHamilRequest: key boleh tidak dikirim (sebelumnya 500).
                'berat_badan_sebelum_hamil' => $data['berat_badan_sebelum_hamil'] ?? null,
                'lila_baseline' => $data['lila_baseline'] ?? null,
                'hpht' => $data['hpht_pendaftaran'],
                'kepemilikan_buku_kia' => $data['kepemilikan_buku_kia'],
                'status' => 'aktif',
                'created_by' => $userId,
            ]);

            DB::commit();

            return $bumil->load('kehamilanAktif');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Mengambil data ibu hamil beserta data flattened kehamilan aktif
     */
    public function getIbuHamilById(int $id, $user): array
    {
        $query = IbuHamil::with(['nagari', 'posyandu', 'creator:'.User::KOLOM_PUBLIK, 'updater:'.User::KOLOM_PUBLIK, 'kehamilanAktif']);

        // Isolasi data

        $bumil = $query->findOrFail($id);
        $kehamilan = $bumil->kehamilanAktif;

        $flattened = $bumil->toArray();
        if ($kehamilan) {
            $flattened['kehamilan_ke'] = $kehamilan->kehamilan_ke;
            $flattened['jarak_tahun'] = $kehamilan->jarak_tahun;
            $flattened['jarak_bulan'] = $kehamilan->jarak_bulan;
            $flattened['berat_badan_sebelum_hamil'] = $kehamilan->berat_badan_sebelum_hamil;
            $flattened['tinggi_badan'] = $bumil->tinggi_badan;
            $flattened['lila_baseline'] = $kehamilan->lila_baseline;
            $flattened['hpht_pendaftaran'] = $kehamilan->hpht ? $kehamilan->hpht->format('Y-m-d') : null;
            $flattened['kepemilikan_buku_kia'] = $kehamilan->kepemilikan_buku_kia;
        }

        return $flattened;
    }

    /**
     * Memperbarui data sasaran ibu hamil
     */
    public function updateIbuHamil(IbuHamil $bumil, array $data, int $userId): IbuHamil
    {
        try {
            DB::beginTransaction();

            // 1. Update Biodata Ibu
            $ibuHamilData = Arr::except($data, [
                'kehamilan_ke',
                'jarak_tahun',
                'jarak_bulan',
                'berat_badan_sebelum_hamil',
                'lila_baseline',
                'hpht_pendaftaran',
                'kepemilikan_buku_kia',
            ]);

            $bumil->fill($ibuHamilData);
            if ($bumil->isDirty()) {
                $bumil->updated_by = $userId;
                $bumil->save();
            }

            // 2. Update Episode Kehamilan Aktif
            if ($bumil->kehamilanAktif) {
                // Hanya key yang dikirim yang diubah (semua opsional di UpdateIbuHamilRequest;
                // sebelumnya key yang tidak dikirim membuat 500). Kolom NOT NULL (kehamilan_ke,
                // hpht) tidak ditimpa null.
                $kolomKehamilan = [
                    'kehamilan_ke' => 'kehamilan_ke',
                    'jarak_tahun' => 'jarak_tahun',
                    'jarak_bulan' => 'jarak_bulan',
                    'berat_badan_sebelum_hamil' => 'berat_badan_sebelum_hamil',
                    'lila_baseline' => 'lila_baseline',
                    'hpht_pendaftaran' => 'hpht',
                    'kepemilikan_buku_kia' => 'kepemilikan_buku_kia',
                ];
                $wajibAda = ['kehamilan_ke', 'hpht'];
                $perubahan = [];
                foreach ($kolomKehamilan as $key => $kolom) {
                    if (array_key_exists($key, $data) && ! ($data[$key] === null && in_array($kolom, $wajibAda, true))) {
                        $perubahan[$kolom] = $data[$key];
                    }
                }
                $bumil->kehamilanAktif->fill($perubahan);

                if ($bumil->kehamilanAktif->isDirty()) {
                    $bumil->kehamilanAktif->updated_by = $userId;
                    $bumil->kehamilanAktif->save();
                }
            }

            DB::commit();

            return $bumil->load('kehamilanAktif');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Menambahkan kehamilan baru (otomatis menutup yang sebelumnya jika ada)
     */
    public function tambahKehamilan(IbuHamil $bumil, array $data, int $userId): Kehamilan
    {
        try {
            DB::beginTransaction();

            // Validasi Root Cause: Cegah penutupan paksa tanpa tanggal_selesai
            if ($bumil->kehamilanAktif) {
                throw new \Exception('Ibu masih memiliki kehamilan aktif. Harap selesaikan (Catat Persalinan/Keguguran) kehamilan sebelumnya terlebih dahulu sebelum mendaftarkan kehamilan baru.');
            }

            // Buat Episode Kehamilan Baru
            $kehamilanBaru = $bumil->kehamilans()->create([
                'kehamilan_ke' => $data['kehamilan_ke'],
                'jarak_tahun' => $data['jarak_tahun'] ?? null,
                'jarak_bulan' => $data['jarak_bulan'] ?? null,
                'berat_badan_sebelum_hamil' => $data['berat_badan_sebelum_hamil'] ?? null,
                'lila_baseline' => $data['lila_baseline'] ?? null,
                'hpht' => $data['hpht_pendaftaran'],
                'kepemilikan_buku_kia' => $data['kepemilikan_buku_kia'],
                'status' => 'aktif',
                'created_by' => $userId,
            ]);

            // TB yang diisi di form Hamil Baru memperbarui identitas ibu (sebelumnya dibuang diam-diam).
            if (isset($data['tinggi_badan'])) {
                $bumil->update(['tinggi_badan' => $data['tinggi_badan'], 'updated_by' => $userId]);
            }

            DB::commit();

            return $kehamilanBaru;
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            // Dua permintaan "Hamil Baru" bersamaan: index unik kehamilans_ibu_aktif_unique menolak
            // kehamilan aktif kedua; laporkan sama seperti pengecekan di atas, bukan 500.
            DB::rollBack();
            throw new \Exception('Ibu masih memiliki kehamilan aktif. Harap selesaikan (Catat Persalinan/Keguguran) kehamilan sebelumnya terlebih dahulu sebelum mendaftarkan kehamilan baru.', 422);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Menutup status kehamilan secara manual
     */
    public function tutupKehamilan(IbuHamil $bumil, array $data, int $userId): IbuHamil
    {
        if (! $bumil->kehamilanAktif) {
            throw new \Exception('Ibu ini tidak memiliki status kehamilan aktif yang dapat ditutup.');
        }

        try {
            DB::beginTransaction();

            $kehamilanAktif = $bumil->kehamilanAktif;

            if ($kehamilanAktif->hpht && Carbon::parse($data['tanggal_selesai'])->lt($kehamilanAktif->hpht)) {
                throw new \Exception('Tanggal selesai tidak boleh sebelum HPHT kehamilan ('.$kehamilanAktif->hpht->format('d-m-Y').').', 422);
            }

            if ($anc = $kehamilanAktif->kunjunganAncSesudah($data['tanggal_selesai'])) {
                throw new \Exception('Ada kunjungan ANC tanggal '.$anc->translatedFormat('d M Y').' sesudah tanggal yang diisi. Periksa kembali tanggal persalinan/keguguran, atau minta bidan merevisi kunjungan tersebut.', 422);
            }

            $updateData = [
                'status' => $data['status'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'catatan' => $data['catatan'] ?? null,
                'updated_by' => $userId,
            ];

            if ($data['status'] === 'selesai') {
                $updateData['persalinan_ke'] = $data['persalinan_ke'];
                $updateData['tempat_persalinan'] = $data['tempat_persalinan'];
            }

            $kehamilanAktif->update($updateData);

            DB::commit();

            return $bumil->load('kehamilanAktif');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
