@extends('admin.layouts.master')
@section('content')
@php
    $isAdmin = Auth::guard('admin')->check();
    $isWatchmen = Auth::guard('watchmen')->check();
    $homeRoute = $isAdmin ? url('admin/dashboard') : url('watchmen/dashboard');
    $pageEyebrow = $isAdmin ? 'Maintenance Desk' : 'Property Support';
    $pageDescription = $isAdmin
        ? 'Review every reported issue, monitor property-level service pressure, and move cases forward by updating status directly from the list.'
        : 'Track the issues you have reported for your property, keep details accurate, and follow progress while admin manages status updates.';
    $pendingCount = $maintenanceIssues->where('status', 'pending')->count();
    $inProgressCount = $maintenanceIssues->where('status', 'in_progress')->count();
    $resolvedCount = $maintenanceIssues->where('status', 'resolved')->count();
    $urgentCount = $maintenanceIssues->where('priority', 'urgent')->count();
@endphp

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{ $common['title'] }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ $homeRoute }}">Home</a></li>
                        <li class="breadcrumb-item active">{{ $common['title'] }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="maintenance-list-shell">
                <div class="maintenance-list-hero">
                    <div class="maintenance-list-hero__content">
                        <span class="maintenance-list-eyebrow">{{ $pageEyebrow }}</span>
                        <h2>{{ $common['title'] }}</h2>
                        <p>{{ $pageDescription }}</p>
                    </div>
                    <div class="maintenance-list-hero__actions">
                        @if($isWatchmen)
                            <a href="{{ route('maintenance-issue.create') }}" class="btn btn-primary maintenance-list-add-btn">
                                <i class="fa-solid fa-plus"></i>
                                <span>Report Issue</span>
                            </a>
                        @else
                            <div class="maintenance-list-hero-note">
                                <span>Admin Control</span>
                                <strong>Status updates available in the table below</strong>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="maintenance-list-stats">
                    <div class="maintenance-list-stat-card">
                        <span class="maintenance-list-stat-card__label">Total Issues</span>
                        <strong>{{ $maintenanceIssues->count() }}</strong>
                        <p>Records currently visible in this workspace.</p>
                    </div>
                    <div class="maintenance-list-stat-card">
                        <span class="maintenance-list-stat-card__label">Pending</span>
                        <strong>{{ $pendingCount }}</strong>
                        <p>Items waiting for action or review.</p>
                    </div>
                    <div class="maintenance-list-stat-card">
                        <span class="maintenance-list-stat-card__label">In Progress</span>
                        <strong>{{ $inProgressCount }}</strong>
                        <p>Issues already moving through maintenance.</p>
                    </div>
                    <div class="maintenance-list-stat-card">
                        <span class="maintenance-list-stat-card__label">{{ $isAdmin ? 'Resolved' : 'Urgent' }}</span>
                        <strong>{{ $isAdmin ? $resolvedCount : $urgentCount }}</strong>
                        <p>{{ $isAdmin ? 'Cases completed and closed.' : 'High-priority issues needing attention.' }}</p>
                    </div>
                </div>

                <div class="card maintenance-list-card">
                    <div class="card-header maintenance-list-card__header">
                        <div>
                            <h3>Issue Directory</h3>
                            <p>View issue details, property context, reporting source, and the latest workflow state in one place.</p>
                        </div>
                    </div>

                    <div class="card-body maintenance-list-card__body">
                        @if(Session::has('success_message'))
                            <div class="alert alert-success alert-dismissible fade show" id="validation-alert" role="alert">
                                <strong>Success:</strong> {{ Session::get('success_message') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="maintenance-table-wrap">
                            <table id="vehicle" class="table table-hover maintenance-list-table">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Image</th>
                                        <th>Property</th>
                                        <th>Issue Raised By</th>
                                        <th>Issue Details</th>
                                        <th>Type</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Reported At</th>
                                        @if($isWatchmen)
                                            <th class="text-center">Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($maintenanceIssues as $key => $maintenanceIssue)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                <div class="maintenance-table-image-wrap">
                                                    <img
                                                        class="maintenance-table-image"
                                                        src="{{ !empty($maintenanceIssue->images[0]) ? asset($maintenanceIssue->images[0]) : asset('assets/images/avatar.png') }}"
                                                        alt="{{ $maintenanceIssue->title ?? 'Maintenance issue' }}">
                                                </div>
                                            </td>
                                            <td>
                                                <span class="maintenance-property-pill">{{ $maintenanceIssue->property?->name ?? 'Not assigned' }}</span>
                                            </td>
                                            <td>
                                                <div class="maintenance-cell-main">
                                                    <strong>{{ $maintenanceIssue->watchmen?->name ?? '-' }}</strong>
                                                    <span>{{ $isAdmin ? 'Reported by watchman' : 'Reported by you' }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="maintenance-issue-copy">
                                                    <strong>{{ $maintenanceIssue->title ?? '-' }}</strong>
                                                    <p>{{ \Illuminate\Support\Str::limit($maintenanceIssue->description ?? '-', 90) }}</p>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="maintenance-type-pill">
                                                    {{ ucfirst(str_replace('_', ' ', $maintenanceIssue->maintenance_type ?? '')) ?: '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="priority-badge priority-badge--{{ $maintenanceIssue->priority ?? 'low' }}">
                                                    {{ ucfirst($maintenanceIssue->priority ?? 'low') }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($isAdmin)
                                                    <form method="POST" action="{{ route('admin.maintenance-issue.update-status', encrypt($maintenanceIssue->id)) }}" class="maintenance-status-form">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="status" class="form-control maintenance-status-select" onchange="this.form.submit()">
                                                            <option value="pending" {{ $maintenanceIssue->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="in_progress" {{ $maintenanceIssue->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                            <option value="resolved" {{ $maintenanceIssue->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                                            <option value="rejected" {{ $maintenanceIssue->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                        </select>
                                                    </form>
                                                @else
                                                    <span class="status-badge status-badge--{{ str_replace('_', '-', $maintenanceIssue->status ?? 'pending') }}">
                                                        {{ ucwords(str_replace('_', ' ', $maintenanceIssue->status ?? 'pending')) }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="maintenance-date-chip">
                                                    <i class="fa-regular fa-calendar-check"></i>
                                                    <span>{{ $maintenanceIssue->reported_at ? $maintenanceIssue->reported_at->format('d M Y') : '-' }}</span>
                                                </span>
                                            </td>
                                            @if($isWatchmen)
                                                <td class="text-center">
                                                    <div class="maintenance-action-group">
                                                        <a href="{{ route('maintenance-issue.edit', encrypt($maintenanceIssue['id'])) }}"
                                                            class="maintenance-action-btn maintenance-action-btn--edit"
                                                            title="Edit Maintenance Issue">
                                                            <i class="fa-solid fa-pencil"></i>
                                                        </a>
                                                        <a href="javascript:void(0)"
                                                            data-delete-url="{{ route('maintenance-issue.destroy', encrypt($maintenanceIssue['id'])) }}"
                                                            class="confirmDeleteMaintenanceIssue maintenance-action-btn maintenance-action-btn--delete"
                                                            name="Delete Maintenance Issue"
                                                            title="Delete Maintenance Issue">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ $isWatchmen ? 10 : 9 }}">
                                                <div class="maintenance-list-empty">
                                                    <i class="fa-solid fa-screwdriver-wrench"></i>
                                                    <h4>No maintenance issues found</h4>
                                                    <p>{{ $isWatchmen ? 'Report the first issue for your property to start the maintenance workflow.' : 'No maintenance issues have been reported yet across the available properties.' }}</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('script')
<script>
$(document).on('click', '.confirmDeleteMaintenanceIssue', function () {
    var deleteUrl = $(this).data('delete-url');

    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire(
                'Deleted!',
                'Your file has been deleted.',
                'success'
            );

            window.location.href = deleteUrl;
        }
    });
});
</script>
@endpush
