<?php

namespace App\Http\Controllers\Api\MasterData;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * @group 2. Master Data
 *
 * Endpoint tertutup khusus Admin untuk mengelola data Pengguna Sistem.
 */
class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Daftar Akun Petugas
     *
     * <aside class="notice">Hak Akses: <b>Admin, Koordinator</b></aside>
     * Menampilkan daftar seluruh akun petugas posyandu.
     *
     * @queryParam search string nullable Pencarian berdasarkan nama atau username. Example: Bidan
     * @queryParam role string nullable Filter berdasarkan role petugas. Example: kader
     * @queryParam posyandu_id integer nullable Filter berdasarkan penugasan Posyandu. Example: 1
     * @queryParam limit integer nullable Batasan jumlah data per halaman. Example: 15
     *
     * @response 200 { "success": true, "message": "Daftar pengguna berhasil dimuat.", "data": {} }
     */
    public function index(Request $request)
    {
        $users = $this->userService->getPaginatedUsers(
            $request->search,
            $request->role,
            $request->integer('posyandu_id') ?: null,
            $request->query('limit'),
            $request->user()->role !== 'admin'
        );

        return response()->json([
            'success' => true,
            'message' => 'Daftar pengguna berhasil dimuat.',
            'data' => $users,
        ], 200);
    }

    /**
     * Registrasi Akun Petugas Baru
     *
     * <aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>
     * Membuat akun baru dan mengaitkannya dengan Posyandu tertentu.
     *
     * @bodyParam nip string nullable NIP Pegawai.
     * @bodyParam username string required Username unik untuk login.
     * @bodyParam password string required Kata sandi minimal 6 karakter.
     * @bodyParam nama_lengkap string required Nama lengkap petugas.
     * @bodyParam jenis_kelamin string required Jenis kelamin (L/P).
     * @bodyParam no_hp string nullable Nomor handphone aktif.
     * @bodyParam alamat_lengkap string nullable Alamat lengkap tinggal.
     * @bodyParam role string required Peran petugas (admin/kader/nakes/bidan/petugas_gizi/dll).
     * @bodyParam posyandu_ids array nullable Array ID Posyandu tempat bertugas (wajib bagi kader & bidan). Example: [1, 2]
     *
     * @response 201 { "success": true, "message": "Akun berhasil dibuat.", "data": {} }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nip' => 'nullable|string|max:50',
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')],
            'password' => 'required|string|min:6',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'nullable|string|max:20',
            'alamat_lengkap' => 'nullable|string',
            'role' => 'required|in:admin,kepala_puskesmas,kader,nakes,bidan,petugas_gizi,koordinator_imunisasi,koordinator_gizi',
            'posyandu_ids' => [
                Rule::requiredIf(in_array($request->role, ['kader', 'bidan'])),
                'nullable',
                'array',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->role === 'kader' && is_array($value) && count($value) > 1) {
                        $fail('Kader hanya boleh ditugaskan pada maksimal 1 Posyandu.');
                    }
                },
            ],
            'posyandu_ids.*' => 'exists:posyandus,id,deleted_at,NULL',
        ], [
            'username.unique' => 'Username sudah digunakan',
        ]);

        $posyanduIds = $request->input('posyandu_ids', []);
        unset($validatedData['posyandu_ids']);

        $user = $this->userService->storeUser($validatedData, $posyanduIds);

        return response()->json([
            'success' => true,
            'message' => 'Akun pengguna baru berhasil didaftarkan.',
            'data' => $user,
        ], 201);
    }

    /**
     * Detail Akun Petugas
     *
     * <aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>
     *
     * @urlParam id integer required ID Pengguna.
     *
     * @response 200 { "success": true, "message": "Detail pengguna berhasil dimuat.", "data": {} }
     */
    public function show($id)
    {
        $user = $this->userService->getUserById($id);

        return response()->json([
            'success' => true,
            'data' => $user,
        ], 200);
    }

    /**
     * Revisi Akun Petugas
     *
     * <aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>
     * Dapat mengubah role dan memindahkan penempatan Posyandu petugas.
     *
     * @urlParam id integer required ID Pengguna.
     *
     * @bodyParam nip string nullable NIP Pegawai.
     * @bodyParam username string required Username unik untuk login.
     * @bodyParam password string nullable Kosongkan jika tidak ingin ganti password.
     * @bodyParam nama_lengkap string required Nama lengkap petugas.
     * @bodyParam jenis_kelamin string required Jenis kelamin (L/P).
     * @bodyParam no_hp string nullable Nomor handphone aktif.
     * @bodyParam alamat_lengkap string nullable Alamat lengkap tinggal.
     * @bodyParam role string required Peran petugas.
     * @bodyParam posyandu_ids array nullable Array ID Posyandu tempat bertugas.
     *
     * @response 200 { "success": true, "message": "Akun berhasil diperbarui.", "data": {} }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validatedData = $request->validate([
            'nip' => 'nullable|string|max:50',
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($user->id)],
            'password' => 'nullable|string|min:6',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'nullable|string|max:20',
            'alamat_lengkap' => 'nullable|string',
            'role' => 'required|in:admin,kepala_puskesmas,kader,nakes,bidan,petugas_gizi,koordinator_imunisasi,koordinator_gizi',
            'posyandu_ids' => [
                Rule::requiredIf(in_array($request->role, ['kader', 'bidan'])),
                'nullable',
                'array',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->role === 'kader' && is_array($value) && count($value) > 1) {
                        $fail('Kader hanya boleh ditugaskan pada maksimal 1 Posyandu.');
                    }
                },
            ],
            'posyandu_ids.*' => 'exists:posyandus,id,deleted_at,NULL',
        ]);

        $posyanduIds = $request->input('posyandu_ids', []);
        $hasPosyanduIdsKey = $request->has('posyandu_ids');
        unset($validatedData['posyandu_ids']);

        if (empty($validatedData['password'])) {
            unset($validatedData['password']);
        }

        try {
            $user = $this->userService->updateUser($user, $validatedData, $posyanduIds, $hasPosyanduIdsKey);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data profil pengguna berhasil diperbarui.',
            'data' => $user,
        ], 200);
    }

    /**
     * Hapus Akun Petugas
     *
     * <aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>
     *
     * @urlParam id integer required ID Pengguna.
     *
     * @response 200 { "success": true, "message": "Akun pengguna berhasil dihapus." }
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $this->userService->deleteUser($user, auth()->id());

            return response()->json([
                'success' => true,
                'message' => 'Akun pengguna berhasil dinonaktifkan.',
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }
}
