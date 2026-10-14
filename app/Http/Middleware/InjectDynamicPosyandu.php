<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class InjectDynamicPosyandu
{
    /**
     * Handle an incoming request.
     *
     * Middleware ini berfungsi untuk menggantikan relasi $user->posyandus yang statis (dari tabel pivot posyandu_user)
     * menjadi dinamis berdasarkan jadwal pelayanan bulan berjalan, khusus untuk role klinis global (Nakes dan Petugas Gizi).
     * Hal ini sangat krusial untuk mengisolasi data (Data Isolation) dan mencegah Nakes mengakses data Posyandu
     * yang tidak mereka layani pada bulan ini.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Hanya jalankan logika ini jika user ada dan memiliki Clinical Global Role
        if ($user && $user->isClinicalGlobalRole()) {
            // Nilai query yang bukan bulan/tahun wajar diabaikan (pakai bulan berjalan): `?tahun=abc`
            // sebelumnya diteruskan mentah ke whereYear dan menjadi 500 di PostgreSQL. Validasi
            // per endpoint (mis. ekspor, dasbor) tetap berlaku di controller masing-masing.
            $bulan = filter_var($request->query('bulan'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]]);
            $tahun = filter_var($request->query('tahun'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 2000, 'max_range' => 2100]]);
            $currentMonth = $bulan !== false ? $bulan : Carbon::now()->month;
            $currentYear = $tahun !== false ? $tahun : Carbon::now()->year;

            // Posyandu dari jadwal disetujui bulan ini (lihat User::posyanduPenugasanJadwal).
            $assignedPosyandus = $user->posyanduPenugasanJadwal($currentMonth, $currentYear);

            // Override (suntikkan) relasi posyandus secara real-time pada instance user yang sedang request
            $user->setRelation('posyandus', $assignedPosyandus);
        }

        return $next($request);
    }
}
