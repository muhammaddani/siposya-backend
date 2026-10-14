<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function getPaginatedUsers(?string $search = null, ?string $role = null, ?int $posyanduId = null, ?string $limit = null, bool $kolomPublikSaja = false)
    {
        // Non-admin (koordinator: memilih petugas jadwal) hanya butuh id/nama/role; nip, no_hp,
        // alamat, dan penugasan tidak dikirim (BE2#9).
        $query = $kolomPublikSaja
            ? User::query()->select(explode(',', User::KOLOM_PUBLIK))
            : User::with('posyandus.nagari');

        if ($search) {
            $like = DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $like) {
                $q->where('nama_lengkap', $like, "%{$search}%")
                    ->orWhere('username', $like, "%{$search}%");
            });
        }

        if ($role) {
            $query->where('role', $role);
        }

        if ($posyanduId) {
            $query->whereHas('posyandus', function ($q) use ($posyanduId) {
                $q->where('posyandus.id', $posyanduId);
            });
        }

        $query->orderByRaw("
            CASE role
                WHEN 'admin' THEN 1
                WHEN 'kepala_puskesmas' THEN 2
                WHEN 'koordinator_imunisasi' THEN 3
                WHEN 'koordinator_gizi' THEN 4
                WHEN 'bidan' THEN 5
                WHEN 'nakes' THEN 6
                WHEN 'petugas_gizi' THEN 7
                WHEN 'kader' THEN 8
                ELSE 99
            END ASC
        ")->orderBy('nama_lengkap', 'asc');

        if ($limit === 'all') {
            return $query->get();
        }

        return $query->paginate(15);
    }

    public function getUserById(int $id): User
    {
        return User::with('posyandus.nagari')->findOrFail($id);
    }

    public function storeUser(array $data, array $posyanduIds): User
    {
        return DB::transaction(function () use ($data, $posyanduIds) {
            $newUser = User::create($data);

            if (in_array($data['role'] ?? '', ['kader', 'bidan']) && !empty($posyanduIds)) {
                $newUser->posyandus()->sync($posyanduIds);

                $newUser->load('posyandus');
                $newPosyandus = $newUser->posyandus->pluck('nama_posyandu')->join(', ');
                
                activity()
                    ->performedOn($newUser)
                    ->causedBy(auth()->user())
                    ->withProperties([
                        'attributes' => ['penugasan_posyandu' => $newPosyandus]
                    ])
                    ->log('created');
            }

            return $newUser->load('posyandus');
        });
    }

    public function updateUser(User $user, array $data, ?array $posyanduIds, bool $hasPosyanduIdsKey): User
    {
        // Admin tidak boleh mengubah role akunnya sendiri: mencegah sistem kehilangan admin terakhir.
        if ($user->id === auth()->id() && isset($data['role']) && $data['role'] !== $user->role) {
            throw new \Exception('Anda tidak dapat mengubah role akun Anda sendiri.', 422);
        }

        DB::transaction(function () use ($user, $data, $posyanduIds, $hasPosyanduIdsKey) {
            $oldPosyandus = $user->posyandus->pluck('nama_posyandu')->join(', ') ?: 'Tidak ada';

            $user->update($data);

            // Reset password oleh admin: semua sesi lama user harus berakhir, dan tercatat di audit log
            // (kolom password sengaja tidak di-log oleh LogsActivity).
            if (! empty($data['password'])) {
                $jumlahToken = $user->tokens()->delete();

                activity('auth')
                    ->performedOn($user)
                    ->causedBy(auth()->user())
                    ->withProperties(['sesi_dicabut' => $jumlahToken])
                    ->log('password_reset_by_admin');
            }

            $currentRole = $data['role'] ?? $user->role;

            if (in_array($currentRole, ['kader', 'bidan'])) {
                if ($hasPosyanduIdsKey) {
                    $user->posyandus()->sync($posyanduIds ?? []);
                }
            } else {
                // Pastikan role global mutlak tidak memiliki ikatan posyandu lokal
                $user->posyandus()->sync([]);
            }

            $user->load('posyandus');
            $newPosyandus = $user->posyandus->pluck('nama_posyandu')->join(', ') ?: 'Tidak ada (Dihapus / Akses Global)';

            if ($oldPosyandus !== $newPosyandus) {
                // Ambil log aktivitas terakhir yang baru saja dibuat oleh $user->update()
                $lastActivity = \Spatie\Activitylog\Models\Activity::forSubject($user)->latest()->first();
                
                if ($lastActivity && $lastActivity->created_at->diffInSeconds(now()) < 5) {
                    // Gabungkan perubahan pivot posyandu ke dalam log yang sama agar rapi (1 kotak di UI)
                    $props = $lastActivity->properties->toArray();
                    $props['old']['penugasan_posyandu'] = $oldPosyandus;
                    $props['attributes']['penugasan_posyandu'] = $newPosyandus;
                    $lastActivity->properties = $props;
                    $lastActivity->save();
                } else {
                    // Fallback jika log utama tidak ada (misal update profile tidak mengubah apa-apa kecuali posyandu)
                    activity()
                        ->performedOn($user)
                        ->causedBy(auth()->user())
                        ->withProperties([
                            'old' => ['penugasan_posyandu' => $oldPosyandus],
                            'attributes' => ['penugasan_posyandu' => $newPosyandus]
                        ])
                        ->log('updated');
                }
            }
        });

        return $user;
    }

    public function deleteUser(User $user, int $authUserId): void
    {
        if ($authUserId === $user->id) {
            throw new \Exception('Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.', 422);
        }

        $user->delete();
    }
}
