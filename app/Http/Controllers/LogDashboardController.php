<?php

namespace App\Http\Controllers;

use App\Models\NewResidenceReport;
use App\Models\Reps;
use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LogDashboardController extends Controller
{
    /**
     * Dashboard log sistem: jumlah akun, akun online, dan jumlah laporan
     * (insiden + penduduk baru), beserta log terbaru.
     *
     * "Online" = memiliki last_seen_at dalam 15 menit terakhir.
     */
    public function index(Request $request)
    {
        $totalUsers = User::count();

        $onlineUsers = User::whereNotNull('last_seen_at')
            ->where('last_seen_at', '>=', Carbon::now()->subMinutes(15))
            ->count();

        $totalIncidents = Reps::count();
        $totalNewResidence = NewResidenceReport::count();

        $recentLogs = SystemLog::with('actor')->orderBy('created_at', 'desc')->limit(10)->get();

        return view('logs.dashboard', compact(
            'totalUsers', 'onlineUsers', 'totalIncidents', 'totalNewResidence', 'recentLogs'
        ));
    }
}
