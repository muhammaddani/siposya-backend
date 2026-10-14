<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ExportService
{
    /**
     * Dapatkan ID Posyandu yang valid untuk proses Export e-PPGBM
     */
    public function getValidPosyanduId(array $filters, $user): int
    {
        $validator = Validator::make($filters, [
            'bulan' => 'nullable|integer|min:1|max:12',
            'tahun' => 'nullable|integer|min:2000|max:2050',
            'posyandu_id' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $requestedPosyanduId = ! empty($filters['posyandu_id']) ? (int) $filters['posyandu_id'] : null;

        if ($user->isGlobalRole()) {
            if (! $requestedPosyanduId) {
                throw new \Exception('Role ini wajib memilih parameter posyandu_id.', 422);
            }

            return $requestedPosyanduId;
        }

        $allowedPosyanduIds = $user->posyandus->pluck('id')->toArray();

        if (count($allowedPosyanduIds) === 1) {
            if ($requestedPosyanduId && $requestedPosyanduId !== $allowedPosyanduIds[0]) {
                throw new \Exception('Akses ditolak. Posyandu yang diminta berada di luar wilayah tugas Anda.', 403);
            }

            return $allowedPosyanduIds[0];
        }

        if (count($allowedPosyanduIds) > 1) {
            if (! $requestedPosyanduId) {
                throw new \Exception('Anda mengelola lebih dari 1 Posyandu. Silakan pilih Posyandu mana yang ingin diekspor.', 422);
            }

            if (! in_array($requestedPosyanduId, $allowedPosyanduIds, true)) {
                throw new \Exception('Akses ditolak. Posyandu yang dipilih berada di luar wilayah tugas Anda.', 403);
            }

            return $requestedPosyanduId;
        }

        throw new \Exception('Anda belum ditugaskan ke Posyandu manapun.', 403);
    }
}
