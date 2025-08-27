<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::with(['latestUpdate', 'latestUpdate.user'])
            ->where('is_active', true)
            ->get();
            
        $todayUpdates = ActivityUpdate::with(['activity', 'user'])
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('activities.index', compact('activities', 'todayUpdates'));
    }

    public function create()
    {
        return view('activities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'default_remark' => 'nullable|string'
        ]);
        $validated['is_active'] = true;
        Activity::create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Activity created successfully.');
    }

    public function updateStatus(Request $request, Activity $activity)
    {
        \Log::info('Update status called for activity: ' . $activity->id);
        \Log::info('Request data: ', $request->all());
        
        try {
            $validated = $request->validate([
                'status' => 'required|in:done,pending',
                'remark' => 'nullable|string',
                'sms_count' => 'nullable|integer',
                'log_sms_count' => 'nullable|integer'
            ]);

            // Create a new activity update
            ActivityUpdate::create([
                'activity_id' => $activity->id,
                'user_id' => Auth::id(),
                'status' => $validated['status'],
                'remark' => $validated['remark'] ?? $activity->default_remark,
                'sms_count' => $validated['sms_count'] ?? null,
                'log_sms_count' => $validated['log_sms_count'] ?? null
            ]);

            \Log::info('Activity update created successfully');

            // Check if it's an AJAX request
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Activity status updated successfully.'
                ]);
            }

            return redirect()->route('dashboard')
                ->with('success', 'Activity status updated successfully.');

        } catch (\Exception $e) {
            \Log::error('Error updating activity: ' . $e->getMessage());
            
            // Check if it's an AJAX request
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating activity: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('dashboard')
                ->with('error', 'Error updating activity: ' . $e->getMessage());
        }
    }
}