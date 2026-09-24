<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $query = ActivityLog::with('user')->latest();

        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        $logs = $query->paginate(30)->withQueryString();

        return view('admin.log.index', compact('logs', 'from', 'to'));
    }

    public function destroyOld(Request $request)
    {
        $request->validate([
            'older_than_days' => ['required'],
        ]);

        $value = $request->input('older_than_days');

        if ($value === 'all') {
            $count = ActivityLog::count();
            ActivityLog::query()->delete();
            $label = 'semua log aktivitas';
        } else {
            $days = (int) $value;
            $cutoff = now()->subDays($days);
            $count = ActivityLog::where('created_at', '<', $cutoff)->count();
            ActivityLog::where('created_at', '<', $cutoff)->delete();
            $label = "log lebih lama dari {$days} hari";
        }

        ActivityLog::record("Menghapus {$label} ({$count} baris).");

        $filters = array_filter($request->only(['from', 'to']));

        return redirect()
            ->route('admin.log.index', $filters)
            ->with('success', "Berhasil menghapus {$count} baris log aktivitas.");
    }
}
