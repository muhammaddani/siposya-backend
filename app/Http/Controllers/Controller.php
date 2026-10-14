<?php

namespace App\Http\Controllers;

use App\Models\JadwalMonitoringMpasi;
use App\Models\JadwalPosyandu;

abstract class Controller
{
    /**
     * Memvalidasi apakah user memiliki akses ke posyandu tertentu (Mencegah IDOR).
     */
    protected function checkPosyanduAccess($posyanduId, $historicalDate = null, $isReadOnly = false)
    {
        $user = auth()->user();

        // 1. Role Global (Bebas Akses)
        if ($user->isGlobalRole() && ! $user->isClinicalGlobalRole()) {
            return true;
        }

        // 1.5. Akses Read-Only untuk Role Klinis Global
        // Petugas Gizi & Nakes bisa melihat riwayat (Read-Only) meski tidak ada jadwal bulan ini.
        if ($isReadOnly && $user->isClinicalGlobalRole()) {
            return true;
        }

        // 2. Role Terikat Jadwal Pelayanan Kunjungan (Hanya untuk aksi operasional/Write)
        if ($user->isClinicalGlobalRole()) {
            $date = $historicalDate ? \Carbon\Carbon::parse($historicalDate) : now();
            $month = $date->month;
            $year = $date->year;

            // Cek apakah dia ditugaskan di Jadwal Posyandu BULAN INI yang telah disetujui
            $isAssigned = JadwalPosyandu::where('posyandu_id', $posyanduId)
                ->whereMonth('tanggal_sesi', $month)
                ->whereYear('tanggal_sesi', $year)
                ->where('status_acc', 'disetujui')
                ->whereHas('petugas', function ($q) use ($user) {
                    $q->where('users.id', $user->id);
                })->exists();

            if ($isAssigned) {
                return true;
            }

            // Cek khusus Petugas Gizi di Jadwal MPASI BULAN INI yang telah disetujui
            $isAssignedMpasi = JadwalMonitoringMpasi::where('status_acc', 'disetujui')
                ->whereHas('jadwalPosyandu', function ($q) use ($posyanduId, $month, $year) {
                    $q->where('posyandu_id', $posyanduId)->whereMonth('tanggal_sesi', $month)->whereYear('tanggal_sesi', $year);
                })->whereHas('petugas', function ($q) use ($user) {
                    $q->where('users.id', $user->id);
                })->exists();

            if ($isAssignedMpasi) {
                return true;
            }

            abort(403, 'Akses ditolak. Anda tidak ditugaskan pada jadwal Posyandu ini untuk bulan ini.');
        }

        // 3. Role Terikat Wilayah (Kader & Bidan)
        $posyanduIds = $user->posyandus->pluck('id')->toArray();
        if (! in_array($posyanduId, $posyanduIds)) {
            abort(403, 'Akses ditolak. Objek data ini berada di luar wilayah Posyandu Anda.');
        }

        return true;
    }

    /**
     * Standardized JSON Error Response for Exceptions.
     * Prevents Invalid Status Code crashes from PDOExceptions (e.g. '23000').
     */
    protected function errorResponse(\Exception $e, $defaultCode = 422)
    {
        // 1. Biarkan Exception bawaan Laravel / Symfony ditangani oleh bootstrap/app.php
        if ($e instanceof \Illuminate\Database\QueryException ||
            $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ||
            $e instanceof \Illuminate\Validation\ValidationException ||
            $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface ||
            $e instanceof \Illuminate\Auth\AuthenticationException ||
            $e instanceof \Illuminate\Auth\Access\AuthorizationException) {
            throw $e;
        }

        // 2. Tangani Exception logika bisnis (biasanya dilempar manual dari Service tanpa code, atau code 4xx)
        $code = $e->getCode();
        $status = (is_numeric($code) && (int)$code >= 400 && (int)$code <= 599) ? (int)$code : $defaultCode;

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], $status);
    }
}
