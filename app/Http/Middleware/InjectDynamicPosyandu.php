<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Posyandu;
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
            $currentMonth = $request->query('bulan') ?? Carbon::now()->month;
            $currentYear = $request->query('tahun') ?? Carbon::now()->year;

            $assignedPosyandus = Posyandu::with('nagari')->whereHas('jadwalPosyandus', function ($q) use ($user, $currentMonth, $currentYear) {
                // Pastikan jadwal berada di bulan dan tahun ini, serta TELAH DISETUJUI
                $q->whereMonth('tanggal_sesi', $currentMonth)
                  ->whereYear('tanggal_sesi', $currentYear)
                  ->where('status_acc', 'disetujui');
                
                $q->where(function ($q2) use ($user) {
                    // Cek apakah Nakes ada di jadwal Posyandu utama (Meja 4)
                    $q2->whereHas('petugas', function ($q3) use ($user) {
                        $q3->where('users.id', $user->id);
                    })
                    // ATAU cek apakah Petugas Gizi ada di sub-jadwal MPASI yang juga telah disetujui
                    ->orWhereHas('jadwalMonitoringMpasi', function ($q4) use ($user) {
                        $q4->where('status_acc', 'disetujui')
                           ->whereHas('petugas', function ($q5) use ($user) {
                               $q5->where('users.id', $user->id);
                           });
                    });
                });
            })->get();

            // Override (suntikkan) relasi posyandus secara real-time pada instance user yang sedang request
            $user->setRelation('posyandus', $assignedPosyandus);
        }

        return $next($request);
    }
}
