@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-gray-800">Activity Reports & Analytics</h1>
            <p class="text-muted">Track and analyze team activity performance</p>
        </div>
        <div class="badge bg-light text-dark fs-6 px-3 py-2">
            <i class="bi bi-calendar-range me-1"></i>
            @if(isset($validated) && isset($validated['start_date']) && isset($validated['end_date']))
                {{ $validated['start_date'] }} to {{ $validated['end_date'] }}
            @else
                Today - {{ now()->format('M j, Y') }}
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-primary">
                        <i class="bi bi-filter-circle me-2"></i>Report Filters
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('reports.generate') }}">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="start_date" class="form-label fw-semibold">Start Date</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" 
                                    value="{{ old('start_date', isset($validated['start_date']) ? $validated['start_date'] : (isset($defaultDates['start_date']) ? $defaultDates['start_date'] : now()->subWeek()->format('Y-m-d'))) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="end_date" class="form-label fw-semibold">End Date</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" 
                                    value="{{ old('end_date', isset($validated['end_date']) ? $validated['end_date'] : (isset($defaultDates['end_date']) ? $defaultDates['end_date'] : now()->format('Y-m-d'))) }}" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-lightning-charge me-1"></i>Generate Report
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Quick Date Filters -->
                    <div class="mt-4">
                        <h6 class="text-muted mb-2">Quick Filters:</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="setDateRange('today')">
                                <i class="bi bi-circle-fill text-success me-1"></i>Today
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" onclick="setDateRange('yesterday')">
                                Yesterday
                            </button>
                            <button type="button" class="btn btn-outline-info btn-sm rounded-pill px-3" onclick="setDateRange('this_week')">
                                This Week
                            </button>
                            <button type="button" class="btn btn-outline-warning btn-sm rounded-pill px-3" onclick="setDateRange('last_week')">
                                Last Week
                            </button>
                            <button type="button" class="btn btn-outline-dark btn-sm rounded-pill px-3" onclick="setDateRange('this_month')">
                                This Month
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(isset($updates) && isset($validated))
    <div class="row">
        <!-- Summary Statistics -->
        @if($summary->count() > 0)
        <div class="col-12 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-primary">
                        <i class="bi bi-graph-up me-2"></i>Performance Summary
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($summary as $item)
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card border-0 bg-gradient-{{ $item->status == 'done' ? 'success' : 'warning' }} text-white shadow">
                                <div class="card-body text-center p-4">
                                    <div class="display-5 fw-bold">{{ $item->count }}</div>
                                    <p class="mb-0 small">
                                        <i class="bi bi-{{ $item->status == 'done' ? 'check-circle' : 'clock' }} me-1"></i>
                                        {{ ucfirst($item->status) }} Activities
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        
                        <!-- Additional Stats -->
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card border-0 bg-gradient-info text-white shadow">
                                <div class="card-body text-center p-4">
                                    <div class="display-5 fw-bold">{{ $updates->count() }}</div>
                                    <p class="mb-0 small">
                                        <i class="bi bi-activity me-1"></i>
                                        Total Updates
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-6 mb-3">
                            <div class="card border-0 bg-gradient-info text-white shadow">
                                <div class="card-body text-center p-4">
                                    <div class="display-5 fw-bold">{{ $allActivities->count() }}</div>
                                    <p class="mb-0 small">
                                        <i class="bi bi-clipboard-check me-1"></i>
                                        Total Activities
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Detailed Report -->
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 text-primary">
                        <i class="bi bi-list-check me-2"></i>
                        Complete Activity Report
                        <small class="text-muted ms-2">
                            ({{ $validated['start_date'] }} to {{ $validated['end_date'] }})
                        </small>
                    </h5>
                    <div class="btn-group">
                        <button class="btn btn-outline-primary btn-sm" onclick="window.print()">
                            <i class="bi bi-printer me-1"></i>Print
                        </button>
                        <button class="btn btn-outline-success btn-sm" onclick="exportToCSV()">
                            <i class="bi bi-download me-1"></i>Export
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <!-- Tabs for different views -->
                    <ul class="nav nav-tabs" id="reportTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="updates-tab" data-bs-toggle="tab" data-bs-target="#updates" type="button" role="tab">
                                <i class="bi bi-clock-history me-1"></i>Activity Updates
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="activities-tab" data-bs-toggle="tab" data-bs-target="#activities" type="button" role="tab">
                                <i class="bi bi-clipboard-check me-1"></i>All Activities
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content p-4">
                        <!-- Updates Tab -->
                        <div class="tab-pane fade show active" id="updates" role="tabpanel">
                            @if($updates->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Date & Time</th>
                                            <th>Activity</th>
                                            <th>Status</th>
                                            <th>Remarks</th>
                                            <th>SMS Metrics</th>
                                            <th>Team Member</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($updates as $update)
                                        <tr class="border-bottom">
                                            <td class="ps-4">
                                                <div class="text-nowrap">{{ $update->created_at->format('M j, Y') }}</div>
                                                <small class="text-muted">{{ $update->created_at->format('h:i A') }}</small>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $update->activity->title }}</div>
                                                <small class="text-muted">{{ Str::limit($update->activity->description, 40) }}</small>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill bg-{{ $update->status == 'done' ? 'success' : 'warning' }} p-2">
                                                    <i class="bi bi-{{ $update->status == 'done' ? 'check-circle' : 'clock' }} me-1"></i>
                                                    {{ ucfirst($update->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($update->remark)
                                                <span class="text-truncate d-inline-block" style="max-width: 200px;" 
                                                    data-bs-toggle="tooltip" title="{{ $update->remark }}">
                                                    {{ Str::limit($update->remark, 50) }}
                                                </span>
                                                @else
                                                <span class="text-muted">No remarks</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($update->sms_count || $update->log_sms_count)
                                                <div class="d-flex gap-3">
                                                    @if($update->sms_count)
                                                    <div>
                                                        <small class="text-muted d-block">SMS</small>
                                                        <span class="fw-bold text-primary">{{ $update->sms_count }}</span>
                                                    </div>
                                                    @endif
                                                    @if($update->log_sms_count)
                                                    <div>
                                                        <small class="text-muted d-block">Log</small>
                                                        <span class="fw-bold text-info">{{ $update->log_sms_count }}</span>
                                                    </div>
                                                    @endif
                                                </div>
                                                @else
                                                <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                        style="width: 32px; height: 32px;">
                                                        <span class="text-white fw-bold">{{ substr($update->user->name, 0, 1) }}</span>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold">{{ $update->user->name }}</div>
                                                        <small class="text-muted">{{ $update->user->position ?? 'Team Member' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="text-center py-5">
                                <i class="bi bi-search display-4 text-muted"></i>
                                <p class="text-muted mt-3">No activity updates found for the selected date range</p>
                            </div>
                            @endif
                        </div>

                        <!-- All Activities Tab -->
                        <div class="tab-pane fade" id="activities" role="tabpanel">
                            @if(isset($allActivities) && $allActivities->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Activity</th>
                                            <th>Description</th>
                                            <th>Current Status</th>
                                            <th>Updates in Period</th>
                                            <th>Last Update</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($allActivities as $activity)
                                        @php 
                                            $periodUpdates = $activity->updates;
                                            $latestUpdate = $activity->latestUpdate;
                                        @endphp
                                        <tr class="border-bottom">
                                            <td class="ps-4 fw-semibold">{{ $activity->title }}</td>
                                            <td>
                                                <span class="text-truncate d-inline-block" style="max-width: 200px;" 
                                                    data-bs-toggle="tooltip" title="{{ $activity->description }}">
                                                    {{ $activity->description ? Str::limit($activity->description, 50) : 'No description' }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($latestUpdate)
                                                    <span class="badge rounded-pill bg-{{ $latestUpdate->status == 'done' ? 'success' : 'warning' }} p-2">
                                                        <i class="bi bi-{{ $latestUpdate->status == 'done' ? 'check-circle' : 'clock' }} me-1"></i>
                                                        {{ ucfirst($latestUpdate->status) }}
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill bg-secondary p-2">
                                                        <i class="bi bi-dash-circle me-1"></i>
                                                        Not Started
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="fw-semibold {{ $periodUpdates->count() > 0 ? 'text-success' : 'text-muted' }}">
                                                    {{ $periodUpdates->count() }} updates
                                                </span>
                                            </td>
                                            <td>
                                                @if($latestUpdate)
                                                    <small class="text-muted">
                                                        {{ $latestUpdate->created_at->format('M j, Y') }}<br>
                                                        <span class="text-primary">{{ $latestUpdate->user->name }}</span>
                                                    </small>
                                                @else
                                                    <span class="text-muted">Never updated</span>
                                                @endif
                                            </td>
                                            
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="text-center py-5">
                                <i class="bi bi-inbox display-4 text-muted"></i>
                                <p class="text-muted mt-3">No activities found</p>
                                <a href="{{ route('activities.create') }}" class="btn btn-primary mt-2">
                                    <i class="bi bi-plus-circle me-2"></i>Create New Activity
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Export buttons -->
                    <div class="d-flex justify-content-between align-items-center p-4 border-top">
                        <div class="text-muted">
                            Showing {{ $updates->count() }} updates across {{ $allActivities->count() }} activities
                        </div>
                        <div class="btn-group">
                            <button class="btn btn-outline-primary" onclick="window.print()">
                                <i class="bi bi-printer me-1"></i>Print Report
                            </button>
                            <button class="btn btn-primary" onclick="exportToCSV()">
                                <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export to CSV
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Initial state when no report has been generated yet -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5">
                    <i class="bi bi-graph-up display-4 text-muted"></i>
                    <h4 class="text-muted mt-3">Generate Your First Report</h4>
                    <p class="text-muted">Select a date range and click "Generate Report" to view activity analytics</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const triggerTabList = [].slice.call(document.querySelectorAll('#reportTabs button'));
    triggerTabList.forEach(function (triggerEl) {
        new bootstrap.Tab(triggerEl);
    });

function setDateRange(range) {
    const today = new Date();
    let startDate, endDate;
    
    switch(range) {
        case 'today':
            startDate = endDate = formatDate(today);
            break;
        case 'yesterday':
            const yesterday = new Date(today);
            yesterday.setDate(yesterday.getDate() - 1);
            startDate = endDate = formatDate(yesterday);
            break;
        case 'this_week':
            const startOfWeek = new Date(today);
            startOfWeek.setDate(today.getDate() - today.getDay());
            endDate = formatDate(today);
            startDate = formatDate(startOfWeek);
            break;
        case 'last_week':
            const startOfLastWeek = new Date(today);
            startOfLastWeek.setDate(today.getDate() - today.getDay() - 7);
            const endOfLastWeek = new Date(startOfLastWeek);
            endOfLastWeek.setDate(startOfLastWeek.getDate() + 6);
            startDate = formatDate(startOfLastWeek);
            endDate = formatDate(endOfLastWeek);
            break;
        case 'this_month':
            startDate = formatDate(new Date(today.getFullYear(), today.getMonth(), 1));
            endDate = formatDate(today);
            break;
    }
    
    document.getElementById('start_date').value = startDate;
    document.getElementById('end_date').value = endDate;
    
    // Auto-submit the form
    document.querySelector('form').submit();
}

function formatDate(date) {
    return date.toISOString().split('T')[0];
}

function exportToCSV() {
    // Simple CSV export implementation
    const table = document.querySelector('table');
    let csv = [];
    
    // Get headers
    const headers = [];
    table.querySelectorAll('thead th').forEach(th => {
        headers.push(th.textContent.trim());
    });
    csv.push(headers.join(','));
    
    // Get rows
    table.querySelectorAll('tbody tr').forEach(row => {
        const rowData = [];
        row.querySelectorAll('td').forEach(cell => {
            rowData.push('"' + cell.textContent.trim().replace(/"/g, '""') + '"');
        });
        csv.push(rowData.join(','));
    });
    
    // Download CSV
    const csvContent = "data:text/csv;charset=utf-8," + csv.join('\n');
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "activity_report.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>
@endpush

<style>
.bg-gradient-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
}
.bg-gradient-warning {
    background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%) !important;
}
.bg-gradient-info {
    background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%) !important;
}
.card {
    border-radius: 12px;
}
.table th {
    border-top: none;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}
.badge {
    font-weight: 500;
}
</style>
@endsection