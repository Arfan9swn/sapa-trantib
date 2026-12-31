<?php

namespace App\Http\Controllers;

use App\Models\Reps;
use App\Models\Cat;
use App\Models\Kelurahan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatRepsController extends Controller
{
    /**
     * Show the statistics page with a pie chart (incidents per RT) and a line
     * chart (daily incidents within the selected month).
     *
     * Only months that actually have incidents are selectable.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $categories = Cat::orderBy('name')->get();
        $kelurahans = Kelurahan::orderBy('nama')->get();

        // Filter kelurahan (opsional). Semua kelurahan dapat dipilih, tidak terbatas pada kelurahan pelapor.
        $selectedKelurahan = $request->input('kelurahan_id');

        // Base queries, difilter per kelurahan saat dipilih.
        $monthBase = Reps::query();
        $rtBase = Reps::query();
        if ($selectedKelurahan) {
            $monthBase->where('kelurahan_id', $selectedKelurahan);
            $rtBase->where('kelurahan_id', $selectedKelurahan);
        }

        // Bulan-bulan yang memiliki minimal satu laporan (hanya yang tersedia).
        $availableMonths = $monthBase->selectRaw('DATE_FORMAT(submitted_at, "%Y-%m") as month')
            ->whereNotNull('submitted_at')
            ->groupByRaw('DATE_FORMAT(submitted_at, "%Y-%m")')
            ->orderByDesc(DB::raw('DATE_FORMAT(submitted_at, "%Y-%m")'))
            ->pluck('month');

        $selectedMonth = $request->input('month', $availableMonths->first() ?? null);

        // --- Pie chart: jumlah insiden per RT (hanya RT yang punya insiden) ---
        $rtLabels = [];
        $rtData = [];
        $rtTotal = 0;

        if ($selectedMonth) {
            $rtIncidents = $rtBase->join('rts', 'rts.rt_number', '=', 'reports.reporter_rt')
                ->select('rts.rt_number', 'rts.head_name', DB::raw('COUNT(*) as total'))
                ->whereRaw("DATE_FORMAT(reports.submitted_at, '%Y-%m') = ?", [$selectedMonth])
                ->groupBy('rts.rt_number', 'rts.head_name')
                ->orderByDesc('total')
                ->get();

            foreach ($rtIncidents as $rt) {
                $rtLabels[] = $rt->rt_number . ' - ' . $rt->head_name;
                $rtData[] = (int) $rt->total;
                $rtTotal += (int) $rt->total;
            }
        }

        // --- Line chart: jumlah insiden per hari dalam bulan yang dipilih ---
        $dates = [];
        $lineData = [];

        if ($selectedMonth) {
            $start = Carbon::parse($selectedMonth . '-01')->startOfMonth();
            $end = clone $start->endOfMonth();

            $reportsPerDay = $monthBase->selectRaw('DATE(submitted_at) as date, COUNT(*) as total')
                ->whereBetween('submitted_at', [$start, $end])
                ->groupBy('date')
                ->orderBy('date', 'asc')
                ->get()
                ->keyBy('date');

            $current = clone $start;
            while ($current <= $end) {
                $dateKey = $current->format('Y-m-d');
                $dates[] = $dateKey;
                $dayReport = $reportsPerDay->get($dateKey);
                $lineData[] = $dayReport ? (int) $dayReport->total : 0;
                $current->addDay();
            }
        }

        $totalReports = $selectedKelurahan ? $monthBase->count() : Reps::count();

        return view('statistics.statistics', compact(
            'totalReports',
            'availableMonths',
            'selectedMonth',
            'rtLabels',
            'rtData',
            'rtTotal',
            'dates',
            'lineData',
            'categories',
            'kelurahans',
            'selectedKelurahan',
        ));
    }
}
