<?php

namespace App\Http\Controllers;

use App\Models\SystemLog;
use Illuminate\Http\Request;

class LogController extends Controller
{
    /**
     * Daftar log sistem. Hanya boleh diakses oleh super_admin (terjaga oleh
     * middleware 'super_admin' pada route).
     */
    public function index(Request $request)
    {
        $query = SystemLog::with('actor')->orderBy('created_at', 'desc');

        $action = $request->input('action');
        if ($action) {
            $query->where('action', $action);
        }

        $search = $request->input('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhere('details', 'like', "%{$search}%")
                    ->orWhereHas('actor', fn ($user) => $user->where('username', 'like', "%{$search}%"));
            });
        }

        $from = $request->input('from');
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }

        $to = $request->input('to');
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        $logs = $query->paginate(20)->withQueryString();
        $actions = SystemLog::distinct()->orderBy('action')->pluck('action');

        return view('logs.index', compact(
            'logs', 'actions', 'action', 'search', 'from', 'to'
        ));
    }
}
