<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AntreanService;

/**
 * @group 6. Pelayanan & Kunjungan
 *
 * Endpoint untuk memantau antrean harian Posyandu.
 */
class AntreanController extends Controller
{
    protected $service;

    public function __construct(AntreanService $service)
    {
        $this->service = $service;
    }

    /**
     * Fungsi Privat / Helper untuk mengambil data berdasarkan status langkah.
     * Menggunakan AntreanService agar logika lebih rapi.
     */
    private function getAntreanByStatus($status)
    {
        $requestedPosyanduId = null;
        if (request()->has('posyandu_id') && request()->query('posyandu_id')) {
            $requestedPosyanduId = request()->integer('posyandu_id') ?: null; // non-numerik diabaikan
        }

        try {
            $data = $this->service->getAntreanByStatus($status, auth()->user(), $requestedPosyanduId);

            return response()->json([
                'success' => true,
                'message' => "Berhasil memuat data antrean untuk status: {$status}",
                'data' => $data,
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }



    /**
     * Semua Antrean (Hari Ini)
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Menampilkan seluruh balita dan bumil yang hadir hari ini.
     *
     * @queryParam posyandu_id integer nullable Filter ID Posyandu (Opsional). Example: 1
     *
     * @response 200 { "success": true, "message": "Data antrean berhasil dimuat.", "data": {} }
     */
    public function hariIni()
    {
        $requestedPosyanduId = null;
        if (request()->has('posyandu_id') && request()->query('posyandu_id')) {
            $requestedPosyanduId = request()->integer('posyandu_id') ?: null; // non-numerik diabaikan
        }

        try {
            $data = $this->service->getAntreanHariIni(auth()->user(), $requestedPosyanduId);

            return response()->json([
                'success' => true,
                'message' => 'Berhasil memuat seluruh sasaran hari ini.',
                'data' => $data,
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Daftar Sasaran Mangkir
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Menampilkan sasaran yang belum hadir di sesi posyandu hari ini.
     *
     * @queryParam posyandu_id integer nullable Filter ID Posyandu (Opsional). Example: 1
     *
     * @response 200 { "success": true, "message": "Berhasil memuat daftar sasaran mangkir / belum hadir.", "data": {} }
     */
    public function mangkir()
    {
        $requestedPosyanduId = null;
        if (request()->has('posyandu_id') && request()->query('posyandu_id')) {
            $requestedPosyanduId = request()->integer('posyandu_id') ?: null; // non-numerik diabaikan
        }

        try {
            $data = $this->service->getAntreanMangkir(auth()->user(), $requestedPosyanduId);

            return response()->json([
                'success' => true,
                'message' => 'Berhasil memuat daftar sasaran mangkir / belum hadir.',
                'data' => $data,
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }
}
