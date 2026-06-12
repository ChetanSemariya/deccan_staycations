@extends('admin.layouts.master')
@section('content')
@php
    $checkedInCount = $guests->where('is_checked_in', 1)->count();
    $notCheckedInCount = $guests->where('is_checked_in', '!=', 1)->count();
    $propertyCoverageCount = $guests->whereNotNull('property_id')->pluck('property_id')->unique()->count();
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
                        <li class="breadcrumb-item"><a href="{{ $homeUrl }}">Home</a></li>
                        <li class="breadcrumb-item active">{{ $common['title'] }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <input type="hidden" id="rootUrl" value="{{ config('app.url') }}">

            <div class="guest-list-shell">
                <div class="guest-list-hero">
                    <div class="guest-list-hero__content">
                        <span class="guest-list-eyebrow">Guest Flow</span>
                        <h2>{{ $common['title'] }}</h2>
                            <p>Track guest stays, property allocation, check-in readiness, and host review completion from one organized operations view.</p>
                    </div>
                    <div class="guest-list-hero__actions">
                        @if($isAdmin)
                            <a href="{{ route('guest.create') }}" class="btn btn-primary guest-list-add-btn">
                                <i class="fa-solid fa-plus"></i>
                                <span>Add Guest</span>
                            </a>
                        @else
                            <div class="guest-list-hero-note">
                                <span>Operational view</span>
                                <strong>{{ $isSales ? 'Review updates available here' : 'Guest check-in updates available here' }}</strong>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="guest-list-stats">
                    <div class="guest-list-stat-card">
                        <span class="guest-list-stat-card__label">Total Guests</span>
                        <strong>{{ $guests->count() }}</strong>
                        <p>Profiles currently visible in the listing.</p>
                    </div>
                    <div class="guest-list-stat-card">
                        <span class="guest-list-stat-card__label">Checked In</span>
                        <strong>{{ $checkedInCount }}</strong>
                        <p>Guests marked as already arrived.</p>
                    </div>
                    <div class="guest-list-stat-card">
                        <span class="guest-list-stat-card__label">Pending Check-In</span>
                        <strong>{{ $notCheckedInCount }}</strong>
                        <p>Guests still awaiting arrival confirmation.</p>
                    </div>
                    <div class="guest-list-stat-card">
                        <span class="guest-list-stat-card__label">Properties Covered</span>
                        <strong>{{ $propertyCoverageCount }}</strong>
                        <p>Unique properties represented in this list.</p>
                    </div>
                    <div class="guest-list-stat-card">
                        <span class="guest-list-stat-card__label">Reviews Given</span>
                        <strong>{{ $guests->where('has_review', 1)->count() }}</strong>
                        <p>Guests already marked as having submitted a host review.</p>
                    </div>
                </div>

                <div class="card guest-list-card">
                    <div class="card-header guest-list-card__header">
                        <div>
                            <h3>Stay Directory</h3>
                            <p>Review booking details, contact information, check-in progress, and host review status.</p>
                        </div>
                    </div>

                    <div class="card-body guest-list-card__body">
                        @if(Session::has('success_message'))
                            <div class="alert alert-success alert-dismissible fade show" id="validation-alert" role="alert">
                                <strong>Success:</strong> {{ Session::get('success_message') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="guest-table-wrap">
                            <table id="vehicle" class="table table-hover guest-list-table">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Profile</th>
                                        <th>Property</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th>Check-In</th>
                                        <th>Check-Out</th>
                                        <th>Guest Status</th>
                                        <th>Has Review given</th>
                                        @if($isAdmin)
                                            <th class="text-center">Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($guests as $key => $guest)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                <div class="guest-table-profile">
                                                    <img
                                                        class="guest-table-profile__image"
                                                        src="{{ $guest->image ? asset($guest->image) : asset('assets/images/avatar.png') }}"
                                                        alt="{{ $guest->name ?? 'Guest' }}">
                                                </div>
                                            </td>
                                            <td>
                                                <span class="guest-property-pill">{{ $guest->property?->name ?? 'Not assigned' }}</span>
                                            </td>
                                            <td>
                                                <div class="guest-cell-main">
                                                    <strong>{{ $guest->name ?? '-' }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="guest-contact-text">{{ $guest->email ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span class="guest-contact-text">{{ $guest->phone_number ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span class="guest-date-chip">
                                                    <i class="fa-regular fa-calendar-check"></i>
                                                    <span>{{ $guest->check_in_date ? $guest->check_in_date->format('d M Y') : '-' }}</span>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="guest-date-chip guest-date-chip--checkout">
                                                    <i class="fa-regular fa-calendar-xmark"></i>
                                                    <span>{{ $guest->check_out_date ? $guest->check_out_date->format('d M Y') : '-' }}</span>
                                                </span>
                                            </td>
                                            <td>
                                                @if($canManageCheckInStatus && $guestStatusRoute)
                                                    <form method="POST" action="{{ route($guestStatusRoute, encrypt($guest->id)) }}" class="guest-status-form">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="is_checked_in" class="form-control guest-status-select" onchange="this.form.submit()">
                                                            <option value="1" {{ $guest->is_checked_in ? 'selected' : '' }}>Checked In</option>
                                                            <option value="0" {{ ! $guest->is_checked_in ? 'selected' : '' }}>Pending</option>
                                                        </select>
                                                    </form>
                                                @else
                                                    <span class="status-badge {{ $guest->is_checked_in ? 'status-badge--resolved' : 'status-badge--pending' }}">
                                                        {{ $guest->is_checked_in ? 'Checked In' : 'Pending' }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($canManageReviewStatus && $guestReviewRoute)
                                                    <form method="POST" action="{{ route($guestReviewRoute, encrypt($guest->id)) }}" class="guest-status-form">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="has_review" class="form-control guest-status-select" onchange="this.form.submit()">
                                                            <option value="1" {{ $guest->has_review ? 'selected' : '' }}>Yes</option>
                                                            <option value="0" {{ ! $guest->has_review ? 'selected' : '' }}>No</option>
                                                        </select>
                                                    </form>
                                                @else
                                                    <span class="status-badge {{ $guest->has_review ? 'status-badge--resolved' : 'status-badge--pending' }}">
                                                        {{ $guest->has_review ? 'Yes' : 'No' }}
                                                    </span>
                                                @endif
                                            </td>
                                            @if($isAdmin)
                                                <td class="text-center">
                                                    <div class="guest-action-group">
                                                        <a href="{{ route('guest.edit', encrypt($guest['id'])) }}"
                                                            class="guest-action-btn guest-action-btn--edit"
                                                            title="Edit Guest">
                                                            <i class="fa-solid fa-pencil"></i>
                                                        </a>
                                                        <a href="javascript:void(0)"
                                                            record="guest/delete"
                                                            record_id="{{ encrypt($guest['id']) }}"
                                                            class="confirmDelete guest-action-btn guest-action-btn--delete"
                                                            name="Delete Guest"
                                                            title="Delete Guest">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ $isAdmin ? 11 : 10 }}">
                                                <div class="guest-list-empty">
                                                    <i class="fa-solid fa-bed"></i>
                                                    <h4>No guests found</h4>
                                                    <p>Add your first guest record to start tracking arrivals and stay activity.</p>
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
