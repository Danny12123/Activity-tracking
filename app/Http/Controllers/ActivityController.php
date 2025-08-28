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

        $validated = $request->validate([
            'status' => 'required|in:done,pending',
            'remark' => 'nullable|string',
            'sms_count' => 'nullable|integer',
            'log_sms_count' => 'nullable|integer'
        ]);

        // Create or update manually
        $update = ActivityUpdate::firstOrNew([
            'activity_id' => $activity->id,
            'user_id' => Auth::id(),
        ]);

        $update->status = $validated['status'];
        $update->remark = $validated['remark'] ?? $activity->default_remark;
        $update->sms_count = $validated['sms_count'] ?? $update->sms_count;
        $update->log_sms_count = $validated['log_sms_count'] ?? $update->log_sms_count;

        $update->save();

        \Log::info('Saved update: ', $update->toArray());

        return redirect()->route('dashboard')
            ->with('success', 'Activity status updated successfully.');
    }

}