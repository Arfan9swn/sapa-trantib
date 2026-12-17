<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    /**
     * Landing page with database-backed statistics.
     * All values are computed from the DB; empty states render gracefully.
     */
    public function index(Request $request)
    {
        $totalIssues = Issue::count();
        $resolvedIssues = Issue::where('status', 'resolved')->count();
        $activeIssues = Issue::whereIn('status', ['open', 'in_progress'])->count();
        $rejectedIssues = Issue::where('status', 'rejected')->count();

        // Registered citizens (role = 'warga' in this codebase).
        $registeredCitizens = User::where('role', 'warga')->count();

        // Resolution rate %, guarded against division by zero.
        $resolutionRate = $totalIssues > 0
            ? round(($resolvedIssues / $totalIssues) * 100, 1)
            : 0;

        // Average resolution time (minutes), only over resolved issues.
        $avgResolutionMinutes = Issue::whereNotNull('resolved_at')
            ->whereNotNull('created_at')
            ->avg(DB::raw('TIMESTAMPDIFF(MINUTE, created_at, resolved_at)'));
        $avgResolutionMinutes = $avgResolutionMinutes ? round($avgResolutionMinutes) : null;

        // Most reported category.
        $topCategory = Issue::select('category', DB::raw('COUNT(*) as count'))
            ->groupBy('category')
            ->orderByDesc('count')
            ->first();

        // All categories with counts (for categories overview grid).
        $categories = Issue::select('category', DB::raw('COUNT(*) as count'))
            ->groupBy('category')
            ->orderByDesc('count')
            ->get();

        // Recent reports (eager-load user to avoid N+1).
        $recentReports = Issue::with('user')
            ->latest('created_at')
            ->take(6)
            ->get();

        return view('welcome', compact(
            'totalIssues',
            'resolvedIssues',
            'activeIssues',
            'rejectedIssues',
            'registeredCitizens',
            'resolutionRate',
            'avgResolutionMinutes',
            'topCategory',
            'categories',
            'recentReports'
        ));
    }
}
