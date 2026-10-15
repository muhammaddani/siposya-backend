<?php

namespace App\Http\Controllers\Api\System;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\EvaluasiMpasiBalita;
use App\Models\IbuHamil;
use App\Models\JadwalMonitoringMpasi;
use App\Models\JadwalPosyandu;
use App\Models\Kehamilan;
use App\Models\KunjunganBalita;
use App\Models\KunjunganBumil;
use App\Models\KunjunganNifas;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

/**
 * @group 8. Riwayat Aktivitas
 *
 * Endpoint untuk melihat riwayat perubahan data.
 */
class AuditLogController extends Controller
{
    private $modelMap = [
        'balita' => Balita::class,
        'bumil' => IbuHamil::class,
        'kehamilan' => Kehamilan::class,
        'kunjungan-balita' => KunjunganBalita::class,
        'kunjungan-bumil' => KunjunganBumil::class,
        'evaluasi-mpasi' => EvaluasiMpasiBalita::class,
        'user' => User::class,
        'posyandu' => Posyandu::class,
        'nagari' => Nagari::class,
        'jadwal-posyandu' => JadwalPosyandu::class,
        'jadwal-mpasi' => JadwalMonitoringMpasi::class,
        'kunjungan-nifas' => KunjunganNifas::class,
    ];

    private function filterInternalFields($data)
    {
        if (! $data || ! is_array($data)) {
            return $data;
        }
        $hidden = ['created_at', 'updated_at', 'id', 'password', 'remember_token'];

        return array_diff_key($data, array_flip($hidden));
    }

    /**
     * Lihat Semua Log Aktivitas
     *
     * <aside class="notice">Hak Akses Eksklusif: <b>Admin Mutlak</b></aside>
     *
     * Menampilkan daftar riwayat perubahan data (Audit Trail) dari seluruh aktivitas sistem.
     * Menggunakan Spatie Activitylog untuk merekam secara pasif (background) semua perubahan model.
     *
     * @queryParam date_from date nullable Filter tanggal mulai (YYYY-MM-DD). Example: 2024-01-01
     * @queryParam date_to date nullable Filter tanggal akhir (YYYY-MM-DD). Example: 2024-12-31
     * @queryParam causer_id integer nullable Filter ID pengguna yang melakukan aksi. Example: 1
     * @queryParam subject_type string nullable Filter jenis data (balita, bumil, kunjungan-balita, dll). Example: balita
     * @queryParam event string nullable Filter jenis aksi (created, updated, deleted). Example: updated
     * @queryParam keyword string nullable Pencarian kata kunci pada detail perubahan. Example: Budi
     * @queryParam per_page integer nullable Jumlah data per halaman. Default: 15. Example: 15
     *
     * @response 200 { "success": true, "message": "Berhasil memuat log aktivitas.", "data": {} }
     */
    public function index(Request $request)
    {
        // Pelaku yang akunnya sudah dihapus (soft delete) tetap ditampilkan namanya.
        $query = Activity::with(['causer' => function ($morphTo) {
            $morphTo->constrain([User::class => fn ($q) => $q->withTrashed()]);
        }, 'subject' => function ($morphTo) {
            $morphTo->morphWith([
                KunjunganBalita::class => ['balita' => function ($q) {
                    $q->withTrashed();
                }],
                EvaluasiMpasiBalita::class => ['balita' => function ($q) {
                    $q->withTrashed();
                }],
                KunjunganBumil::class => ['ibuHamil' => function ($q) {
                    $q->withTrashed();
                }],
                KunjunganNifas::class => ['kehamilan.ibu' => function ($q) {
                    $q->withTrashed();
                }],
                Kehamilan::class => ['ibu' => function ($q) {
                    $q->withTrashed();
                }],
                JadwalPosyandu::class => ['posyandu'],
                JadwalMonitoringMpasi::class => ['jadwalPosyandu.posyandu'],
            ]);
        }])->orderBy('created_at', 'desc');

        if ($request->has('date_from') && ! empty($request->date_from)) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && ! empty($request->date_to)) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->has('causer_id') && ! empty($request->causer_id) && $request->causer_id !== 'all') {
            $query->where('causer_id', $request->causer_id);
        }

        if ($request->has('subject_type') && ! empty($request->subject_type) && $request->subject_type !== 'all') {
            if (array_key_exists($request->subject_type, $this->modelMap)) {
                $query->where('subject_type', $this->modelMap[$request->subject_type]);
            }
        }

        if ($request->has('event') && ! empty($request->event) && $request->event !== 'all') {
            $query->where('event', $request->event);
        }

        if ($request->has('keyword') && ! empty($request->keyword)) {
            $keyword = strtolower($request->keyword);
            $likeOperator = \DB::connection()->getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';

            $query->where(function ($q) use ($keyword, $likeOperator) {
                $q->where('description', $likeOperator, "%{$keyword}%")
                    ->orWhere('properties', $likeOperator, "%{$keyword}%");
            });
        }

        $perPage = $request->input('per_page', 15);
        $logs = $query->paginate($perPage);

        $formattedLogs = collect($logs->items())->map(function ($log) {
            $modelType = array_search($log->subject_type, $this->modelMap);

            return $this->formatLog($log, $modelType);
        });

        return response()->json([
            'success' => true,
            'message' => 'Riwayat audit berhasil dimuat.',
            'data' => $formattedLogs,
            'pagination' => [
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
                'per_page' => $logs->perPage(),
                'total' => $logs->total(),
            ],
        ], 200);
    }

    private function formatLog($log, $modelType)
    {
        $identity = '-';

        // Fallback properties for soft deleted items
        $props = $log->properties;
        $attr = $props['attributes'] ?? [];
        $old = $props['old'] ?? [];

        $fallbackName = $attr['nama_anak'] ?? $old['nama_anak'] ??
                        $attr['nama_ibu'] ?? $old['nama_ibu'] ??
                        $attr['nama_lengkap'] ?? $old['nama_lengkap'] ??
                        $attr['nama_posyandu'] ?? $old['nama_posyandu'] ??
                        $attr['nama_nagari'] ?? $old['nama_nagari'] ??
                        $attr['nama'] ?? $old['nama'] ?? null;

        $fallbackNik = $attr['nik'] ?? $old['nik'] ?? null;

        if ($log->subject) {
            if ($modelType === 'balita') {
                $identity = $log->subject->nama_anak.' ('.$log->subject->nik.')';
            } elseif ($modelType === 'bumil') {
                $identity = $log->subject->nama_ibu.' ('.$log->subject->nik.')';
            } elseif ($modelType === 'kunjungan-balita') {
                $balita = $log->subject->balita; // Sudah diload dengan eager loading withTrashed()
                $identity = $balita ? $balita->nama_anak.' ('.$balita->nik.')' : '-';
            } elseif ($modelType === 'evaluasi-mpasi') {
                $balita = $log->subject->balita; // Sudah diload dengan eager loading withTrashed()
                $identity = $balita ? $balita->nama_anak.' ('.$balita->nik.')' : '-';
            } elseif ($modelType === 'kunjungan-bumil') {
                $bumil = $log->subject->ibuHamil; // Sudah diload dengan eager loading withTrashed()
                $identity = $bumil ? $bumil->nama_ibu.' ('.$bumil->nik.')' : '-';
            } elseif ($modelType === 'kunjungan-nifas') {
                $kehamilan = $log->subject->kehamilan;
                $ibu = $kehamilan ? $kehamilan->ibu : null;
                $identity = $ibu ? $ibu->nama_ibu.' ('.$ibu->nik.')' : '-';
            } elseif ($modelType === 'kehamilan') {
                $ibu = $log->subject->ibu; // Sudah diload dengan eager loading withTrashed()
                $identity = $ibu ? $ibu->nama_ibu.' ('.$ibu->nik.')' : 'Kehamilan ke-'.$log->subject->kehamilan_ke;
            } elseif ($modelType === 'user') {
                $identity = $log->subject->nama_lengkap;
            } elseif ($modelType === 'posyandu') {
                $identity = $log->subject->nama_posyandu;
            } elseif ($modelType === 'nagari') {
                $identity = $log->subject->nama_nagari;
            } elseif ($modelType === 'jadwal-posyandu') {
                $posyandu = $log->subject->posyandu;
                $identity = ($posyandu ? $posyandu->nama_posyandu : 'Posyandu').' - '.($log->subject->tanggal_sesi ? $log->subject->tanggal_sesi->format('Y-m-d') : '-');
            } elseif ($modelType === 'jadwal-mpasi') {
                $jp = $log->subject->jadwalPosyandu;
                $posyandu = $jp ? $jp->posyandu : null;
                $identity = ($posyandu ? $posyandu->nama_posyandu : 'MPASI').' - Triwulan '.($jp && $jp->tanggal_sesi ? ceil($jp->tanggal_sesi->format('n') / 3).' '.$jp->tanggal_sesi->format('Y') : '-');
            }
        } else {
            // Subject is deleted
            if ($fallbackName) {
                if (in_array($modelType, ['balita', 'bumil', 'user'])) {
                    $identity = $fallbackName.($fallbackNik ? " ($fallbackNik)" : '').' [Terhapus]';
                } elseif ($modelType === 'posyandu') {
                    $identity = $fallbackName.' [Terhapus]';
                }
            } elseif (in_array($modelType, ['kunjungan-balita', 'evaluasi-mpasi'])) {
                $balitaId = $attr['balita_id'] ?? $old['balita_id'] ?? null;
                $balita = $balitaId ? \App\Models\Balita::withTrashed()->find($balitaId) : null;
                $identity = 'Balita: ' . ($balita ? $balita->nama_anak . ' (' . $balita->nik . ')' : 'ID ' . $balitaId);
            } elseif ($modelType === 'kunjungan-bumil' || $modelType === 'kehamilan') {
                $bumilId = $attr['ibu_hamil_id'] ?? $old['ibu_hamil_id'] ?? null;
                $bumil = $bumilId ? \App\Models\IbuHamil::withTrashed()->find($bumilId) : null;
                $identity = 'Ibu Hamil: ' . ($bumil ? $bumil->nama_ibu . ' (' . $bumil->nik . ')' : 'ID ' . $bumilId);
            } elseif ($modelType === 'kunjungan-nifas') {
                $kehamilanId = $attr['kehamilan_id'] ?? $old['kehamilan_id'] ?? null;
                $kehamilan = $kehamilanId ? \App\Models\Kehamilan::withTrashed()->with(['ibu' => function($q) { $q->withTrashed(); }])->find($kehamilanId) : null;
                $ibu = $kehamilan ? $kehamilan->ibu : null;
                $identity = 'Nifas: ' . ($ibu ? $ibu->nama_ibu . ' (' . $ibu->nik . ')' : 'ID ' . $kehamilanId);
            } elseif ($modelType === 'jadwal-posyandu') {
                $posyanduId = $attr['posyandu_id'] ?? $old['posyandu_id'] ?? null;
                $posyandu = $posyanduId ? \App\Models\Posyandu::withTrashed()->find($posyanduId) : null;
                $tgl = $attr['tanggal_sesi'] ?? $old['tanggal_sesi'] ?? '-';
                $identity = ($posyandu ? $posyandu->nama_posyandu : 'Posyandu ID ' . $posyanduId) . ' - ' . $tgl . ' [Terhapus]';
            } elseif ($modelType === 'jadwal-mpasi') {
                $jpId = $attr['jadwal_posyandu_id'] ?? $old['jadwal_posyandu_id'] ?? null;
                $identity = 'Jadwal MPASI (Posyandu Sesi ID: ' . $jpId . ') [Terhapus]';
            } elseif ($modelType === 'nagari') {
                $identity = ($fallbackName ? $fallbackName : 'Nagari') . ' [Terhapus]';
            }
        }

        return [
            'id' => $log->id,
            'model_type' => $modelType,
            'subject_id' => $log->subject_id,
            'identitas_sasaran' => $identity,
            'aksi' => $log->description,
            'event' => $log->event ?? $log->description,
            'waktu' => $log->created_at->format('Y-m-d H:i:s'),
            'causer_id' => $log->causer_id,
            'pelaku' => $log->causer
                ? $log->causer->nama_lengkap.($log->causer->trashed() ? ' [Akun Dihapus]' : '')
                : 'Sistem / Tidak Diketahui',
            'role_pelaku' => $log->causer ? $log->causer->role : '-',
            'data_lama' => $this->filterInternalFields($old),
            'data_baru' => $this->filterInternalFields($attr),
        ];
    }
}
