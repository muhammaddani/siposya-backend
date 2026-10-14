<?php

namespace App\Http\Controllers;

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
            // Ditugaskan bulan itu lewat jadwal posyandu atau jadwal MPASI yang disetujui.
            if ($posyanduId && $user->ditugaskanDiPosyandu((int) $posyanduId, $historicalDate)) {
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
