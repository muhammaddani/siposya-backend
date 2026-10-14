<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Posyandu;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * @group 1. Autentikasi & Profil
 *
 * Endpoint dasar untuk proses otentikasi (login/logout) dan manajemen sesi pengguna.
 */
class AuthController extends Controller
{
    protected $service;

    public function __construct(AuthService $service)
    {
        $this->service = $service;
    }

    /**
     * Login Pengguna
     *
     * <aside class="notice">Hak Akses: <b>Publik (Tanpa Token)</b></aside>
     *
     * Autentikasi pengguna menggunakan kredensial (Username & Password).
     * Endpoint ini tidak memerlukan token (Public). Mengembalikan Bearer Token untuk akses selanjutnya.
     *
     * @unauthenticated
     *
     * @bodyParam username string required Username kader/bidan/nakes/admin. Example: bidan_rani
     * @bodyParam password string required Kata sandi pengguna. Example: secret123
     *
     * @response 200 { "success": true, "message": "Login berhasil.", "data": {} }
     * @response 401 { "success": false, "message": "Username atau password salah." }
     */
    public function login(Request $request)
    {
        try {
            $data = $this->service->login($request->all(), $request->ip(), $request->userAgent());

            return response()->json([
                'success' => true,
                'message' => 'Login berhasil.',
                'data' => $data,
            ], 200);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Cek Profil (Me)
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Mengambil informasi lengkap profil pengguna yang sedang login saat ini.
     * Sudah termasuk relasi Posyandu dan Nagari tempat petugas ditugaskan.
     *
     * @response 200 { "success": true, "data": {} }
     */
    public function me(Request $request)
    {
        // Nakes/petugas gizi: posyandu dari jadwal bulan ini (bukan pivot, yang memang kosong untuk mereka).
        $user = $request->user()->muatPosyanduPenugasan();

        return response()->json([
            'success' => true,
            'data' => $user,
        ], 200);
    }

    /**
     * Logout (Keluar)
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Menghancurkan token pengguna saat ini. Pengguna harus login ulang setelah memanggil endpoint ini.
     *
     * @bodyParam reason string nullable Alasan logout (manual/idle_timeout). Default: manual. Example: manual
     *
     * @response 200 { "success": true, "message": "Logout berhasil." }
     */
    public function logout(Request $request)
    {
        $reason = $request->input('reason', 'manual');
        $this->service->logout($request->user(), $request->user()->currentAccessToken(), $request->ip(), $request->userAgent(), $reason);

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ], 200);
    }

    /**
     * Logout Semua Perangkat
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Menghancurkan seluruh token pengguna yang aktif di semua perangkat.
     *
     * @response 200 { "success": true, "message": "Berhasil keluar dari semua perangkat." }
     */
    public function logoutAll(Request $request)
    {
        $this->service->logoutAll($request->user(), $request->ip(), $request->userAgent());

        return response()->json([
            'success' => true,
            'message' => 'Berhasil keluar dari semua perangkat.',
        ], 200);
    }

    /**
     * Ubah Profil
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Memperbarui profil pengguna yang sedang login.
     *
     * @bodyParam nama_lengkap string required Nama lengkap pengguna. Example: Bidan Rani
     * @bodyParam username string required Username untuk login. Harus unik. Example: bidan_rani
     * @bodyParam nip string nullable NIP pegawai jika ada. Example: 198001012005012001
     * @bodyParam jenis_kelamin string nullable Jenis kelamin (L/P). Example: P
     * @bodyParam no_hp string nullable Nomor handphone. Example: 081234567890
     * @bodyParam alamat_lengkap string nullable Alamat tempat tinggal.
     *
     * @response 200 { "success": true, "message": "Profil berhasil diperbarui.", "data": {} }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function updateProfile(Request $request)
    {
        try {
            $user = $this->service->updateProfile($request->user(), $request->all(), $request->ip(), $request->userAgent());

            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil diperbarui.',
                'data' => $user,
            ], 200);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        }
    }

    /**
     * Ubah Kata Sandi
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Mengganti kata sandi pengguna yang sedang login.
     * Diperlukan konfirmasi kata sandi baru (`new_password_confirmation`).
     *
     * @bodyParam current_password string required Kata sandi saat ini. Example: secret123
     * @bodyParam new_password string required Kata sandi baru (min 6 karakter). Example: newsecret123
     * @bodyParam new_password_confirmation string required Konfirmasi kata sandi baru. Example: newsecret123
     *
     * @response 200 { "success": true, "message": "Password berhasil diubah." }
     * @response 422 { "success": false, "message": "Password lama salah." }
     */
    public function password(Request $request)
    {
        try {
            $this->service->changePassword($request->user(), $request->all(), $request->ip(), $request->userAgent());

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diubah.',
            ], 200);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }
}
