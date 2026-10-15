<?php

namespace App\Services;

use App\Models\JadwalPosyandu;
use App\Models\Nagari;
use App\Models\Posyandu;

class MasterWilayahService
{
    public function getSemuaNagari()
    {
        return Nagari::withCount('posyandus')->get();
    }

    public function storeNagari(array $data): Nagari
    {
        return Nagari::create($data);
    }

    public function updateNagari(Nagari $nagari, array $data): Nagari
    {
        $nagari->update($data);

        return $nagari;
    }

    public function deleteNagari(int $id): void
    {
        $nagari = Nagari::findOrFail($id);

        // Nagari dihapus permanen (tanpa soft delete), jadi semua baris yang merujuknya lewat FK
        // harus dihitung termasuk yang sudah di-soft-delete; kalau tidak, FK gagal dan jadi 500.
        $posyandu = Posyandu::withTrashed()->where('nagari_id', $nagari->id)->count();
        if ($posyandu > 0) {
            throw new \Exception('Tidak dapat menghapus Nagari karena masih terdapat '.$posyandu.' Posyandu yang terhubung (termasuk yang sudah dihapus).', 400);
        }

        $sasaran = \App\Models\Balita::withTrashed()->withoutGlobalScopes()->where('nagari_id', $nagari->id)->count()
            + \App\Models\IbuHamil::withTrashed()->withoutGlobalScopes()->where('nagari_id', $nagari->id)->count();
        if ($sasaran > 0) {
            throw new \Exception('Tidak dapat menghapus Nagari karena masih dipakai sebagai domisili '.$sasaran.' data sasaran (balita/ibu hamil).', 400);
        }

        $nagari->delete();
    }

    public function getPaginatedPosyandu(?string $search = null, ?int $nagariId = null, ?string $page = null)
    {
        $query = Posyandu::with('nagari');

        if ($nagariId) {
            $query->where('nagari_id', $nagariId);
        }

        if ($search) {
            $like = \Illuminate\Support\Facades\DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $like) {
                $q->where('nama_posyandu', $like, "%{$search}%")
                    ->orWhereHas('nagari', function ($qNagari) use ($search, $like) {
                        $qNagari->where('nama_nagari', $like, "%{$search}%");
                    });
            });
        }

        $query->orderBy('nama_posyandu', 'asc');

        if ($page) {
            return $query->paginate(15);
        }

        return $query->get();
    }

    public function storePosyandu(array $data): Posyandu
    {
        return Posyandu::create($data);
    }

    public function getPosyanduById(int $id): Posyandu
    {
        return Posyandu::with('nagari')->findOrFail($id);
    }

    public function updatePosyandu(Posyandu $posyandu, array $data): Posyandu
    {
        $posyandu->update($data);

        return $posyandu;
    }

    public function deletePosyandu(Posyandu $posyandu): void
    {
        if ($posyandu->balitas()->count() > 0 || $posyandu->ibuHamils()->count() > 0 || $posyandu->users()->count() > 0) {
            throw new \Exception('Gagal menghapus. Masih ada data sasaran Balita/Ibu Hamil atau Petugas yang terdaftar di Posyandu ini.', 422);
        }

        // Jadwal yang belum berlangsung akan kehilangan nama posyandunya di kalender & persetujuan.
        if (JadwalPosyandu::withoutGlobalScopes()->where('posyandu_id', $posyandu->id)->where('status', '!=', 'selesai')
            ->whereDate('tanggal_sesi', '>=', now()->toDateString())->exists()) {
            throw new \Exception('Gagal menghapus. Posyandu ini masih memiliki jadwal yang belum berlangsung. Hapus atau pindahkan jadwalnya terlebih dahulu.', 422);
        }

        $posyandu->delete();
    }
}
