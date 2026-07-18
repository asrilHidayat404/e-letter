<?php
// app/Http/Controllers/TrackingStatusController.php

namespace App\Http\Controllers;

use App\Models\PengajuanPermohonan;
use App\Models\User;
use OwenIt\Auditing\Models\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogActivityController extends Controller
{
    public function index()
    {
        $logs = Audit::where('auditable_type', 'App\Models\PengajuanPermohonan')
            ->where('event', 'updated')
            ->whereNotNull('old_values->status')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($log) {
                $meta = json_decode($log->meta, true);
                $log->pengaju = User::find($meta['pengaju_id'] ?? null);
                $log->jenis_surat = $meta['jenis_surat'] ?? null;
                $log->detail_permohonan = $meta['detail_permohonan'] ?? null;
                return $log;
            });
        // dd($logs);
        return view('log-activity.index', compact('logs'));
    }
}
