<?php

namespace App\Http\Controllers;

use App\Models\Reps;
use App\Models\Cat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    /**
     * Landing page with database-backed statistics.
     * Reads from the existing reports/categories/users tables;
     * no Issue table needed. Empty states render gracefully.
     */
    public function index(Request $request)
    {
        $totalIssues = Reps::count();
        $resolvedIssues = Reps::where('status', 'resolved')->count();
        $activeIssues = Reps::whereIn('status', ['open', 'in_progress'])->count();
        $rejectedIssues = Reps::where('status', 'rejected')->count();

        // Registered citizens (role = 'warga' in this codebase).
        $registeredCitizens = User::where('role', 'warga')->count();

        // Resolution rate %, guarded against division by zero.
        $resolutionRate = $totalIssues > 0
            ? round(($resolvedIssues / $totalIssues) * 100, 1)
            : 0;

        // Average resolution time (minutes), only over resolved issues.
        $avgResolutionMinutes = Reps::whereNotNull('resolved_at')
            ->whereNotNull('created_at')
            ->avg(DB::raw('TIMESTAMPDIFF(MINUTE, created_at, resolved_at)'));
        $avgResolutionMinutes = $avgResolutionMinutes ? round($avgResolutionMinutes) : null;

        // Most reported category — join with categories to get the name.
        $topCategory = Reps::select('categories.name as category', DB::raw('COUNT(*) as count'))
            ->join('categories', 'reports.category_id', '=', 'categories.category_id')
            ->groupBy('categories.category_id', 'categories.name')
            ->orderByRaw('COUNT(*) DESC')
            ->first();

        // All categories with counts (for categories overview grid).
        $categories = Reps::select('categories.name as category', DB::raw('COUNT(*) as count'))
            ->join('categories', 'reports.category_id', '=', 'categories.category_id')
            ->groupBy('categories.category_id', 'categories.name')
            ->orderByRaw('COUNT(*) DESC')
            ->get();

        // Recent reports (guest-visible, no auth dependency).
        $recentReports = Reps::with('category')->latest('created_at')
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
