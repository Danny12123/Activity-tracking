<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Get today's date
        $today = Carbon::today();
        
        // Get reports for today by default
        $updates = ActivityUpdate::with(['activity', 'user'])
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->get();

        $summary = ActivityUpdate::select(
                'status',
                DB::raw('COUNT(*) as count')
            )
            ->whereDate('created_at', $today)
            ->groupBy('status')
            ->get();

        // Set default date values for the form
        $defaultDates = [
            'start_date' => $today->format('Y-m-d'),
            'end_date' => $today->format('Y-m-d')
        ];

        return view('reports.index', compact('updates', 'summary', 'defaultDates'));
    }

    
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        // Get activity updates for the date range
        $updates = ActivityUpdate::with(['activity', 'user'])
            ->whereBetween('created_at', [
                $validated['start_date'] . ' 00:00:00',
                $validated['end_date'] . ' 23:59:59'
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get ALL activities (even those without updates in this period)
        $allActivities = Activity::with(['updates' => function($query) use ($validated) {
                $query->whereBetween('created_at', [
                    $validated['start_date'] . ' 00:00:00',
                    $validated['end_date'] . ' 23:59:59'
                ]);
            }])
            ->with(['latestUpdate', 'latestUpdate.user']) 
            ->where('is_active', true)
            ->orderBy('title')
            ->get();

        $summary = ActivityUpdate::select(
                'status',
                DB::raw('COUNT(*) as count')
            )
            ->whereBetween('created_at', [
                $validated['start_date'] . ' 00:00:00',
                $validated['end_date'] . ' 23:59:59'
            ])
            ->groupBy('status')
            ->get();

        return view('reports.index', compact('updates', 'allActivities', 'summary', 'validated'));
    }
}