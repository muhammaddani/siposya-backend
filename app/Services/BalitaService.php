<?php

namespace App\Services;

use App\Models\User;
use App\Models\Balita;
use App\Models\IbuHamil;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class BalitaService
{
    /**
     * Get paginated list of Balita with filtering and eager loading
     */
    public function getPaginatedBalita(array $filters, $user, int $perPage = 15): LengthAwarePaginator
    {
        $query = Balita::with(['nagari', 'posyandu']);

        // Isolasi Data: Non-Admin/Koordinator hanya melihat balita di Posyandu yang mereka pegang
        if (! in_array($user->role, ['kepala_puskesmas', 'admin', 'koordinator_imunisasi', 'koordinator_gizi', 'nakes', 'petugas_gizi'])) {
            $posyanduIds = $user->posyandus->pluck('id')->toArray();
            $query->whereIn('posyandu_id', $posyanduIds);
        }

        if (! empty($filters['include_mpasi']) && $filters['include_mpasi'] == true) {
            $query->with('evaluasiMpasi');
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $like = \Illuminate\Support\Facades\DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $like) {
                $q->where('nama_anak', $like, "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('nik_ortu', 'like', "%{$search}%")
                    ->orWhere('nama_ortu', $like, "%{$search}%");
            });
        }

        if (! empty($filters['posyandu_id'])) {
            $query->where('posyandu_id', $filters['posyandu_id']);
        }

        if (! empty($filters['age_range'])) {
            $range = $filters['age_range'];
            // Batas lahir untuk umur bulan penuh hari ini (tanpa overflow akhir bulan: 31 Agustus
            // dikurangi 6 bulan = 28 Februari, bukan 3 Maret), sama dengan calculateAgeInMonths FE.
            $lahir = fn (int $bulan) => now()->startOfDay()->subMonthsNoOverflow($bulan)->toDateString();
            if ($range === '6-23') {
                $query->whereDate('tgl_lahir', '<=', $lahir(6))->whereDate('tgl_lahir', '>', $lahir(24));
            } elseif ($range === '12-23') {
                $query->whereDate('tgl_lahir', '<=', $lahir(12))->whereDate('tgl_lahir', '>', $lahir(24));
            } elseif ($range === '>23') {
                $query->whereDate('tgl_lahir', '<=', $lahir(24));
            } elseif ($range === '0-5') {
                $query->whereDate('tgl_lahir', '>', $lahir(6));
            }
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = ['nama_anak', 'tgl_lahir', 'jenis_kelamin', 'nama_ortu', 'created_at'];
        $allowedDirs = ['asc', 'desc'];

        if (in_array($sortBy, $allowedSorts) && in_array($sortDir, $allowedDirs)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }

    /**
     * Store a new Balita and handle auto-close pregnancy logic
     */
    public function storeBalita(array $data, int $userId): Balita
    {
        $data['created_by'] = $userId;

        try {
            DB::beginTransaction();

            // Cek apakah ada data di tong sampah (soft deleted) dengan NIK yang sama
            $trashedBalita = Balita::onlyTrashed()->where('nik', $data['nik'])->first();

            if ($trashedBalita) {
                // Restore dan perbarui data lama
                $trashedBalita->restore();
                $trashedBalita->update($data);
                $balita = $trashedBalita;
            } else {
                // Buat baru jika tidak ada di tong sampah
                $balita = Balita::create($data);
            }

            $this->autoCloseKehamilanIbu($balita, $userId);

            DB::commit();

            return $balita;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update an existing Balita
     */
    public function updateBalita(Balita $balita, array $data, int $userId): Balita
    {
        $data['updated_by'] = $userId;

        try {
            DB::beginTransaction();
            $balita->update($data);
            DB::commit();

            return $balita;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get a specific Balita with relations based on user role
     */
    public function getBalitaById(int $id, $user): Balita
    {
        $query = Balita::with(['nagari', 'posyandu', 'creator:'.User::KOLOM_PUBLIK, 'updater:'.User::KOLOM_PUBLIK]);

        return $query->findOrFail($id);
    }

    /**
     * Logic for Auto-Close Kehamilan (Fitur Pintar ILP)
     */
    private function autoCloseKehamilanIbu(Balita $balita, int $userId): void
    {
        $nikOrtu = $balita->nik_ortu;
        if (! $nikOrtu) {
            return;
        }

        $bumilAktifQuery = IbuHamil::whereHas('kehamilans', function ($q) {
            $q->where('status', 'aktif');
        })->where(function ($q) use ($nikOrtu) {
            $q->where('nik', $nikOrtu)->orWhere('nik_suami', $nikOrtu);
        });

        $bumilAktifs = $bumilAktifQuery->get();
        $shouldAutoClose = false;
        $bumilToClose = null;

        if ($bumilAktifs->count() === 1) {
            $bumilToClose = $bumilAktifs->first();

            if ($bumilToClose->nik === $nikOrtu) {
                $shouldAutoClose = true;
            } else {
                $totalIstri = IbuHamil::where('nik_suami', $nikOrtu)->count();
                if ($totalIstri <= 1) {
                    $shouldAutoClose = true;
                }
            }
        }

        if ($shouldAutoClose && $bumilToClose) {
            $kehamilanAktif = $bumilToClose->kehamilanAktif;

            // Hanya bayi yang lahir setelah HPHT yang bisa menjadi hasil kehamilan aktif ini.
            // Mendaftarkan kakak (lahir sebelum HPHT) tidak boleh menutup kehamilan yang sedang berjalan.
            $lahirSetelahHpht = $kehamilanAktif?->hpht
                && Carbon::parse($balita->tgl_lahir)->gte($kehamilanAktif->hpht);

            // Ada kunjungan ANC sesudah tanggal lahir bayi: datanya bertentangan, jadi kehamilan tidak
            // ditutup otomatis (bidan menutupnya manual setelah memeriksa). Pendaftaran bayi tetap jalan.
            $tanpaAncSesudahLahir = $kehamilanAktif && ! $kehamilanAktif->kunjunganAncSesudah($balita->tgl_lahir);

            if ($kehamilanAktif && $lahirSetelahHpht && $tanpaAncSesudahLahir) {
                $kehamilanAktif->update([
                    'status' => 'selesai',
                    'tanggal_selesai' => $balita->tgl_lahir,
                    'persalinan_ke' => null, // Assuming this is set later or not strictly required for auto-close
                    'tempat_persalinan' => null,
                    'catatan' => 'Melahirkan otomatis (Balita NIK: '.$balita->nik.')',
                    'updated_by' => $userId,
                ]);
            }
        }
    }
}
