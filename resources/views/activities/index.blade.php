@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-gray-800">Daily Activities Dashboard</h1>
            <p class="text-muted">{{ now()->format('l, F j, Y') }}</p>
        </div>
        <a href="{{ route('activities.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Create New Activity
        </a>
    </div>

    <div class="row">
        <!-- Main Activities Panel -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 text-primary">
                        <i class="bi bi-clipboard-check me-2"></i>Activity Tracking
                    </h5>
                    <span class="badge bg-light text-dark">{{ $activities->count() }} activities</span>
                </div>
                <div class="card-body">
                    @if($activities->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col" class="ps-4">Activity</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Last Update</th>
                                        <th scope="col" class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activities as $activity)
                                        @php $latestUpdate = $activity->latestUpdate; @endphp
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
                                                @if($latestUpdate)
                                                    <small class="text-muted">
                                                        {{ $latestUpdate->created_at->format('h:i A') }}<br>
                                                        <span class="text-primary">{{ $latestUpdate->user->name }}</span>
                                                    </small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" 
                                                    data-bs-toggle="modal" data-bs-target="#updateModal"
                                                    data-activity-id="{{ $activity->id }}"
                                                    data-activity-title="{{ $activity->title }}"
                                                    onclick="setFormAction({{ $activity->id }}, '{{ $activity->title }}')">
                                                    <i class="bi bi-pencil-square me-1"></i>Update
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-4 text-muted"></i>
                            <p class="text-muted mt-3">No activities configured yet.</p>
                            <a href="{{ route('activities.create') }}" class="btn btn-primary mt-2">
                                <i class="bi bi-plus-circle me-2"></i>Create Your First Activity
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Today's Updates Sidebar -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-primary">
                        <i class="bi bi-clock-history me-2"></i>Recent Updates
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($todayUpdates->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($todayUpdates as $update)
                                <div class="list-group-item border-0 py-3 px-4">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="mb-0 fw-semibold text-truncate" style="max-width: 70%;">
                                            {{ $update->activity->title }}
                                        </h6>
                                        <small class="text-muted">{{ $update->created_at->format('h:i A') }}</small>
                                    </div>
                                    
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="badge bg-{{ $update->status == 'done' ? 'success' : 'warning' }} rounded-pill me-2">
                                            {{ ucfirst($update->status) }}
                                        </span>
                                        <small class="text-muted">by {{ $update->user->name }}</small>
                                    </div>
                                    
                                    @if($update->remark)
                                        <p class="mb-0 text-muted small">
                                            <i class="bi bi-chat-quote me-1"></i>
                                            "{{ Str::limit($update->remark, 80) }}"
                                        </p>
                                    @endif
                                    
                                    @if($update->sms_count || $update->log_sms_count)
                                        <div class="mt-2 pt-2 border-top">
                                            <small class="text-muted">
                                                @if($update->sms_count)
                                                    <span class="me-3"><i class="bi bi-phone me-1"></i>SMS: {{ $update->sms_count }}</span>
                                                @endif
                                                @if($update->log_sms_count)
                                                    <span><i class="bi bi-journal-text me-1"></i>Log: {{ $update->log_sms_count }}</span>
                                                @endif
                                            </small>
                                        </div>
                                    @endif
                                </div>
                                @if(!$loop->last)
                                    <hr class="my-0">
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x display-4 text-muted"></i>
                            <p class="text-muted mt-3">No updates recorded today</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Stats Card -->
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-primary">
                        <i class="bi bi-bar-chart me-2"></i>Today's Summary
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h3 class="text-primary mb-0">{{ $todayUpdates->where('status', 'done')->count() }}</h3>
                                <small class="text-muted">Completed</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h3 class="text-warning mb-0">{{ $todayUpdates->where('status', 'pending')->count() }}</h3>
                                <small class="text-muted">Pending</small>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-2">
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-graph-up me-1"></i>View Full Reports
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title text-primary">Update Activity Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateStatusForm" method="POST">
                @csrf
                <div class="modal-body">
                    <h6 id="activityTitle" class="text-muted mb-3"></h6>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label fw-semibold">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="done">Done</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="remark" class="form-label fw-semibold">Remarks</label>
                        <textarea class="form-control" id="remark" name="remark" rows="3" 
                                  placeholder="Add any comments or notes about this activity..."></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sms_count" class="form-label fw-semibold">
                                    <i class="bi bi-phone me-1"></i>SMS Count
                                </label>
                                <input type="number" class="form-control" id="sms_count" name="sms_count" 
                                       placeholder="Enter count">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="log_sms_count" class="form-label fw-semibold">
                                    <i class="bi bi-journal-text me-1"></i>Log SMS Count
                                </label>
                                <input type="number" class="form-control" id="log_sms_count" name="log_sms_count" 
                                       placeholder="Enter log count">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>Save Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function setFormAction(activityId, activityTitle) {
        document.getElementById('activityTitle').textContent = activityTitle;
        document.getElementById('updateStatusForm').action = '/activities/' + activityId + '/update-status';
        
        // Reset form when opening modal
        document.getElementById('updateStatusForm').reset();
    }
    
    // Initialize tooltips and form handling
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Bootstrap tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Handle form submission
        const updateForm = document.getElementById('updateStatusForm');
        if (updateForm) {
            updateForm.addEventListener('submit', function(e) {
                // Show loading state
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...';
                submitBtn.disabled = true;
            });
        }

        // Check for success message on page load
        @if(session('success'))
            // Close any open modals
            const updateModal = document.getElementById('updateModal');
            if (updateModal) {
                const modal = bootstrap.Modal.getInstance(updateModal);
                if (modal) {
                    modal.hide();
                }
            }
            
            // Remove the success message after 3 seconds
            setTimeout(() => {
                const alert = document.querySelector('.alert-success');
                if (alert) {
                    alert.remove();
                }
            }, 3000);
        @endif
    });

    document.getElementById('updateModal').addEventListener('hidden.bs.modal', function () {
        // Small delay to ensure the form submission has processed
        setTimeout(() => {
            @if(session('success'))
                window.location.reload(true); 
            @endif
        }, 100);
    });
</script>
@endpush



<style>
    .spinner-border-sm {
        width: 1rem;
        height: 1rem;
    }
     .spinner {
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.1) !important;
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
    .list-group-item {
        transition: background-color 0.2s ease;
    }
    .list-group-item:hover {
        background-color: #f8f9fa;
    }
</style>
@endsection