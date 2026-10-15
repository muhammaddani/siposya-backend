<?php

namespace App\Services;

use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /** Batas percobaan login GAGAL per username + IP sebelum dikunci sementara. */
    private const MAKS_LOGIN_GAGAL = 5;

    private const DURASI_KUNCI_DETIK = 60;

    /**
     * Otentikasi User (Login)
     */
    public function login(array $credentials, string $ip, string $userAgent): array
    {
        $validator = Validator::make($credentials, [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        // Hanya percobaan gagal yang dihitung (login sah berulang tidak terkunci).
        $kunciLogin = 'login:'.Str::lower($credentials['username']).'|'.$ip;
        if (RateLimiter::tooManyAttempts($kunciLogin, self::MAKS_LOGIN_GAGAL)) {
            $detik = RateLimiter::availableIn($kunciLogin);
            throw new \Exception("Terlalu banyak percobaan login gagal. Coba lagi dalam {$detik} detik.", 429);
        }

        $user = User::with('posyandus.nagari')->where('username', $credentials['username'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->getAuthPassword())) {
            RateLimiter::hit($kunciLogin, self::DURASI_KUNCI_DETIK);

            activity('auth')
                ->withProperties(['username' => $credentials['username'], 'ip' => $ip, 'user_agent' => $userAgent])
                ->log('login_failed');

            throw new \Exception('Username atau password salah.', 401);
        }

        RateLimiter::clear($kunciLogin);

        // Nakes/petugas gizi: posyandu dari jadwal bulan ini (middleware tidak berjalan saat login).
        $user->muatPosyanduPenugasan();

        // Generate Token Sanctum dengan masa berlaku 10 jam (600 menit)
        $token = $user->createToken('posyandu-token', ['*'], now()->addMinutes(600))->plainTextToken;

        activity('auth')
            ->causedBy($user)
            ->withProperties(['ip' => $ip, 'user_agent' => $userAgent])
            ->log('login_success');

        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ];
    }

    /**
     * Perbarui Profil Pengguna
     */
    public function updateProfile(User $user, array $data, string $ip, string $userAgent): User
    {
        $validator = Validator::make($data, [
            'nama_lengkap' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'nip' => 'nullable|string|max:255',
            // Kolom enum NOT NULL: kosong ('' -> null oleh ConvertEmptyStringsToNull) sebelumnya lolos lalu 500.
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'nullable|string|max:20',
            'alamat_lengkap' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $user->update($validator->validated());
        // Sama dengan login & /auth/me: nakes/petugas gizi lewat jadwal, bukan pivot (dulu kosong).
        $user->muatPosyanduPenugasan();

        activity('auth')
            ->causedBy($user)
            ->withProperties(['ip' => $ip, 'user_agent' => $userAgent])
            ->log('profile_updated');

        return $user;
    }

    /**
     * Ubah Kata Sandi
     */
    public function changePassword(User $user, array $data, string $ip, string $userAgent): void
    {
        $validator = Validator::make($data, [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        if (! Hash::check($data['current_password'], $user->getAuthPassword())) {
            throw new \Exception('Password lama salah.', 422);
        }

        $user->update(['password' => $data['new_password']]); // Hash is handled by eloquent cast

        // [BUGFIX: TOKEN KEBAL] Hancurkan semua token aktif di perangkat lain
        $currentToken = $user->currentAccessToken();
        if ($currentToken) {
            $user->tokens()->where('id', '!=', $currentToken->id)->delete();
        } else {
            $user->tokens()->delete();
        }

        activity('auth')
            ->causedBy($user)
            ->withProperties(['ip' => $ip, 'user_agent' => $userAgent])
            ->log('password_changed');
    }

    /**
     * Logout Satu Perangkat
     */
    public function logout(User $user, $token, string $ip, string $userAgent, string $reason = 'manual'): void
    {
        $token->delete();

        $action = $reason === 'idle_timeout' ? 'logout_idle' : 'logout';

        activity('auth')
            ->causedBy($user)
            ->withProperties(['ip' => $ip, 'user_agent' => $userAgent])
            ->log($action);
    }

    /**
     * Logout Semua Perangkat
     */
    public function logoutAll(User $user, string $ip, string $userAgent): void
    {
        $user->tokens()->delete();

        activity('auth')
            ->causedBy($user)
            ->withProperties(['ip' => $ip, 'user_agent' => $userAgent])
            ->log('logout_all');
    }
}
