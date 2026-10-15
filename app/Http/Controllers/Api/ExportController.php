<?php

namespace App\Http\Controllers\Api;

use App\Exports\BalitaIdentitasExport;
use App\Exports\BalitaMpasiExport;
use App\Exports\BalitaUkurExport;
use App\Exports\BumilAncExport;
use App\Exports\BumilIdentitasExport;
use App\Exports\NifasPncExport;
use App\Http\Controllers\Controller;
use App\Services\ExportService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

/**
 * @group 7. Ekspor
 *
 * Endpoint untuk mengekspor data laporan dengan format e-PPGBM.
 * Hanya dapat diakses oleh Kepala Puskesmas, Koordinator, Petugas Gizi, dan Bidan.
 */
class ExportController extends Controller
{
    protected $service;

    public function __construct(ExportService $service)
    {
        $this->service = $service;
    }

    /**
     * Nama file ekspor: nomor format resmi (sama dengan route/FE), jenis data, posyandu, periode.
     * Contoh: ePPGBM_Format3_BalitaMPASI_posyandu_melati_2026-09.xlsx
     */
    private function namaFile(int $format, string $jenis, $posyanduId, $bulan, $tahun): string
    {
        $posyandu = $posyanduId ? \App\Models\Posyandu::withTrashed()->find($posyanduId)?->nama_posyandu : null;
        $bagianPosyandu = $posyandu ? \Illuminate\Support\Str::slug($posyandu, '_') : 'semua_posyandu';

        return sprintf('ePPGBM_Format%d_%s_%s_%04d-%02d.xlsx', $format, $jenis, $bagianPosyandu, (int) $tahun, (int) $bulan);
    }

    private function getValidPosyanduIdOrAbort(Request $request)
    {
        try {
            return $this->service->getValidPosyanduId($request->all(), auth()->user());
        } catch (ValidationException $e) {
            abort(422, $e->getMessage());
        } catch (\Exception $e) {
            throw new \Illuminate\Http\Exceptions\HttpResponseException($this->errorResponse($e));
        }
    }

    /**
     * Format 1: Registrasi Balita
     *
     * <aside class="notice">
     * Hak Akses Laporan:
     * <ul>
     * <li><b>Kepala Puskesmas, Koordinator, & Petugas Gizi:</b> Global (Wajib mengisi parameter <code>posyandu_id</code>)</li>
     * <li><b>Bidan:</b> Lokal (Wajib mengisi <code>posyandu_id</code> jika mengelola > 1 Posyandu)</li>
     * </ul>
     * </aside>
     *
     * Mengekspor data identitas dasar Balita.
     *
     * @queryParam bulan integer nullable Filter bulan (1-12). Default: bulan saat ini. Example: 8
     * @queryParam tahun integer nullable Filter tahun (YYYY). Default: tahun saat ini. Example: 2026
     * @queryParam posyandu_id integer nullable Filter spesifik Posyandu. Example: 1
     *
     * @response 200 { "success": true, "message": "Ekspor data berhasil diunduh.", "data": {} }
     * @response 403 { "success": false, "message": "Akses ditolak. Kader tidak dapat mengekspor." }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function exportBalitaIdentitas(Request $request)
    {
        [$bulan, $tahun] = $this->periode($request);
        $posyanduId = $this->getValidPosyanduIdOrAbort($request);

        $namaFile = $this->namaFile(1, 'BalitaIdentitas', $posyanduId, $bulan, $tahun);

        return Excel::download(new BalitaIdentitasExport($bulan, $tahun, $posyanduId), $namaFile);
    }

    /**
     * Format 2: Pengukuran Balita
     *
     * <aside class="notice">
     * Hak Akses Laporan:
     * <ul>
     * <li><b>Kepala Puskesmas, Koordinator, & Petugas Gizi:</b> Global (Wajib mengisi parameter <code>posyandu_id</code>)</li>
     * <li><b>Bidan:</b> Lokal (Wajib mengisi <code>posyandu_id</code> jika mengelola > 1 Posyandu)</li>
     * </ul>
     * </aside>
     *
     * Mengekspor data penimbangan dan pengukuran antropometri Balita bulanan.
     *
     * @queryParam bulan integer nullable Filter bulan (1-12). Default: bulan saat ini. Example: 8
     * @queryParam tahun integer nullable Filter tahun (YYYY). Default: tahun saat ini. Example: 2026
     * @queryParam posyandu_id integer nullable Filter spesifik Posyandu. Example: 1
     *
     * @response 200 { "success": true, "message": "Ekspor data berhasil diunduh.", "data": {} }
     * @response 403 { "success": false, "message": "Akses ditolak. Kader tidak dapat mengekspor." }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function exportBalitaUkur(Request $request)
    {
        [$bulan, $tahun] = $this->periode($request);
        $posyanduId = $this->getValidPosyanduIdOrAbort($request);

        $namaFile = $this->namaFile(2, 'BalitaUkur', $posyanduId, $bulan, $tahun);

        return Excel::download(new BalitaUkurExport($bulan, $tahun, $posyanduId), $namaFile);
    }

    /**
     * Format 5: Kunjungan ANC Bumil
     *
     * <aside class="notice">
     * Hak Akses Laporan:
     * <ul>
     * <li><b>Kepala Puskesmas, Koordinator, & Petugas Gizi:</b> Global (Wajib mengisi parameter <code>posyandu_id</code>)</li>
     * <li><b>Bidan:</b> Lokal (Wajib mengisi <code>posyandu_id</code> jika mengelola > 1 Posyandu)</li>
     * </ul>
     * </aside>
     *
     * Mengekspor data pemeriksaan Antenatal Care (ANC).
     *
     * @queryParam bulan integer nullable Filter bulan (1-12). Default: bulan saat ini. Example: 8
     * @queryParam tahun integer nullable Filter tahun (YYYY). Default: tahun saat ini. Example: 2026
     * @queryParam posyandu_id integer nullable Filter spesifik Posyandu. Example: 1
     *
     * @response 200 { "success": true, "message": "Ekspor data berhasil diunduh.", "data": {} }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function exportBumilAnc(Request $request)
    {
        [$bulan, $tahun] = $this->periode($request);
        $posyanduId = $this->getValidPosyanduIdOrAbort($request);

        $namaFile = $this->namaFile(5, 'BumilANC', $posyanduId, $bulan, $tahun);

        return Excel::download(new BumilAncExport($bulan, $tahun, $posyanduId), $namaFile);
    }

    /**
     * Format 3: Intervensi/MPASI Balita
     *
     * <aside class="notice">
     * Hak Akses Laporan:
     * <ul>
     * <li><b>Kepala Puskesmas, Koordinator, & Petugas Gizi:</b> Global (Wajib mengisi parameter <code>posyandu_id</code>)</li>
     * <li><b>Bidan:</b> Lokal (Wajib mengisi <code>posyandu_id</code> jika mengelola > 1 Posyandu)</li>
     * </ul>
     * </aside>
     *
     * @queryParam bulan integer nullable Filter bulan (1-12). Default: bulan saat ini. Example: 8
     * @queryParam tahun integer nullable Filter tahun (YYYY). Default: tahun saat ini. Example: 2026
     * @queryParam posyandu_id integer nullable Filter spesifik Posyandu. Example: 1
     *
     * @response 200 { "success": true, "message": "Ekspor data berhasil diunduh.", "data": {} }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function exportBalitaMpasi(Request $request)
    {
        [$bulan, $tahun] = $this->periode($request);
        $posyanduId = $this->getValidPosyanduIdOrAbort($request);

        $namaFile = $this->namaFile(3, 'BalitaMPASI', $posyanduId, $bulan, $tahun);

        return Excel::download(new BalitaMpasiExport($bulan, $tahun, $posyanduId), $namaFile);
    }

    /**
     * Format 4: Identitas Bumil
     *
     * <aside class="notice">
     * Hak Akses Laporan:
     * <ul>
     * <li><b>Kepala Puskesmas, Koordinator, & Petugas Gizi:</b> Global (Wajib mengisi parameter <code>posyandu_id</code>)</li>
     * <li><b>Bidan:</b> Lokal (Wajib mengisi <code>posyandu_id</code> jika mengelola > 1 Posyandu)</li>
     * </ul>
     * </aside>
     *
     * @queryParam bulan integer nullable Filter bulan (1-12). Default: bulan saat ini. Example: 8
     * @queryParam tahun integer nullable Filter tahun (YYYY). Default: tahun saat ini. Example: 2026
     * @queryParam posyandu_id integer nullable Filter spesifik Posyandu. Example: 1
     *
     * @response 200 { "success": true, "message": "Ekspor data berhasil diunduh.", "data": {} }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function exportBumilIdentitas(Request $request)
    {
        [$bulan, $tahun] = $this->periode($request);
        $posyanduId = $this->getValidPosyanduIdOrAbort($request);

        $namaFile = $this->namaFile(4, 'BumilIdentitas', $posyanduId, $bulan, $tahun);

        return Excel::download(new BumilIdentitasExport($bulan, $tahun, $posyanduId), $namaFile);
    }

    /**
     * Format 6: Kunjungan Nifas / PNC
     *
     * <aside class="notice">
     * Hak Akses Eksklusif Laporan:
     * <ul>
     * <li><b>Koordinator & Kepala Puskesmas:</b> Supervisor (Wajib mengisi filter <code>posyandu_id</code>)</li>
     * <li><b>Petugas Gizi:</b> Ahli Gizi (Wajib mengisi filter <code>posyandu_id</code>)</li>
     * <li><b>Bidan:</b> Terbatas pada Posyandu wilayah penugasannya.</li>
     * </ul>
     * <br><i>Kader dan Nakes dilarang keras (diblokir) dari fungsi ekspor data.</i>
     * </aside>
     *
     * Mengekspor data pemantauan ibu nifas (PNC).
     *
     * @queryParam bulan integer nullable Filter bulan (1-12). Default: bulan saat ini. Example: 8
     * @queryParam tahun integer nullable Filter tahun (YYYY). Default: tahun saat ini. Example: 2026
     * @queryParam posyandu_id integer nullable Filter spesifik Posyandu. Example: 1
     *
     * @response 200 { "success": true, "message": "Ekspor data berhasil diunduh.", "data": {} }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function exportNifasPnc(Request $request)
    {
        [$bulan, $tahun] = $this->periode($request);
        $posyanduId = $this->getValidPosyanduIdOrAbort($request);

        $namaFile = $this->namaFile(6, 'IbuNifasPNC', $posyanduId, $bulan, $tahun);

        return Excel::download(new NifasPncExport($bulan, $tahun, $posyanduId), $namaFile);
    }

    /**
     * Bulan & tahun ekspor tervalidasi (default bulan berjalan). Dulu `?bulan=` kosong menjadi null
     * dan menembus sampai scope bertipe int (TypeError 500).
     *
     * @return array{0: int, 1: int}
     */
    private function periode(Request $request): array
    {
        $request->validate([
            'bulan' => 'nullable|integer|between:1,12',
            'tahun' => 'nullable|integer|between:2000,2100',
        ]);

        return [(int) ($request->query('bulan') ?: now()->month), (int) ($request->query('tahun') ?: now()->year)];
    }
}
