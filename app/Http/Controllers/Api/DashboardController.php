<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;

/**
 * @group 3. Dasbor
 *
 * Endpoint untuk melihat ringkasan statistik dan metrik kinerja (D/S) Posyandu.
 */
class DashboardController extends Controller
{
    protected $service;

    public function __construct(DashboardService $service)
    {
        $this->service = $service;
    }

    /**
     * Statistik Total Sasaran
     *
     * <aside class="notice">Hak Akses: <b>Kepala Puskesmas, Koordinator (Global), Bidan (Lokal)</b></aside>
     *
     * Mengembalikan agregat total populasi balita & bumil per Nagari.
     * Bidan hanya dapat melihat statistik Nagari di mana mereka ditugaskan.
     * Kepala Puskesmas dan Koordinator dapat melihat seluruh data agregat se-Kecamatan (Tingkat Puskesmas).
     *
     * @queryParam bulan integer nullable Filter bulan (1-12). Example: 6
     * @queryParam tahun integer nullable Filter tahun (YYYY). Example: 2026
     *
     * @response 200 { "success": true, "message": "Statistik populasi sasaran berhasil dimuat.", "data": {} }
     */
    public function statistikSasaran(Request $request)
    {
        $request->validate([
            'bulan' => 'nullable|integer|min:1|max:12',
            'tahun' => 'nullable|integer|min:2000|max:2050',
        ]);

        try {
            $result = $this->service->getStatistikSasaran($request->all(), auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Statistik populasi sasaran berhasil dimuat.',
                'data' => $result['data'],
                'type' => $result['type'],
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Kinerja Posyandu (D/S)
     *
     * <aside class="notice">Hak Akses: <b>Kepala Puskesmas, Koordinator (Global), Bidan (Lokal)</b></aside>
     *
     * Menghitung indikator keberhasilan Posyandu: D/S (Datang / Sasaran).
     * Menerima parameter query string opsional untuk melihat data historis.
     *
     * @queryParam bulan integer nullable Bulan kunjungan (1-12). Jika kosong, menggunakan bulan saat ini. Example: 6
     * @queryParam tahun integer nullable Tahun kunjungan. Jika kosong, menggunakan tahun saat ini. Example: 2026
     *
     * @response 200 { "success": true, "message": "Kinerja tingkat kehadiran (D/S) berhasil dimuat.", "data": {} }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function kinerjaPosyandu(Request $request)
    {
        $request->validate([
            'bulan' => 'nullable|integer|min:1|max:12',
            'tahun' => 'nullable|integer|min:2000|max:2050',
            'posyandu_id' => 'nullable|integer',
        ]);

        try {
            $data = $this->service->getKinerjaPosyandu($request->all(), auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Kinerja tingkat kehadiran (D/S) berhasil dimuat.',
                'data' => $data,
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }
}
