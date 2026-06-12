@extends('admin.layouts.master')
@section('content')
@php
    $activeWatchmenCount = $watchmens->where('active', 1)->count();
    $inactiveWatchmenCount = $watchmens->where('active', '!=', 1)->count();
    $assignedPropertiesCount = $watchmens->whereNotNull('property_id')->pluck('property_id')->unique()->count();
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
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">{{ $common['title'] }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <input type="hidden" id="rootUrl" value="{{ config('app.url') }}">

            <div class="watchmen-list-shell">
                <div class="watchmen-list-hero">
                    <div class="watchmen-list-hero__content">
                        <span class="watchmen-list-eyebrow">Operations Team</span>
                        <h2>{{ $common['title'] }}</h2>
                        <p>Manage on-ground staff assignments, keep contact details current, and quickly update availability from one place.</p>
                    </div>
                    <div class="watchmen-list-hero__actions">
                        <a href="{{ route('watchmen.create') }}" class="btn btn-primary watchmen-list-add-btn">
                            <i class="fa-solid fa-plus"></i>
                            <span>Add Watchman</span>
                        </a>
                    </div>
                </div>

                <div class="watchmen-list-stats">
                    <div class="watchmen-list-stat-card">
                        <span class="watchmen-list-stat-card__label">Total Watchmen</span>
                        <strong>{{ $watchmens->count() }}</strong>
                        <p>Staff profiles available in the system.</p>
                    </div>
                    <div class="watchmen-list-stat-card">
                        <span class="watchmen-list-stat-card__label">Active Now</span>
                        <strong>{{ $activeWatchmenCount }}</strong>
                        <p>Profiles currently marked available.</p>
                    </div>
                    <div class="watchmen-list-stat-card">
                        <span class="watchmen-list-stat-card__label">Inactive</span>
                        <strong>{{ $inactiveWatchmenCount }}</strong>
                        <p>Profiles switched off from active duty.</p>
                    </div>
                    <div class="watchmen-list-stat-card">
                        <span class="watchmen-list-stat-card__label">Properties Covered</span>
                        <strong>{{ $assignedPropertiesCount }}</strong>
                        <p>Unique properties mapped to watchmen.</p>
                    </div>
                </div>

                <div class="card watchmen-list-card">
                    <div class="card-header watchmen-list-card__header">
                        <div>
                            <h3>Staff Directory</h3>
                            <p>Review assignments, availability, and contact information.</p>
                        </div>
                    </div>

                    <div class="card-body watchmen-list-card__body">
                        @if(Session::has('success_message'))
                            <div class="alert alert-success alert-dismissible fade show" id="validation-alert" role="alert">
                                <strong>Success:</strong> {{ Session::get('success_message') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="watchmen-table-wrap">
                            <table id="vehicle" class="table table-hover watchmen-list-table">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Profile</th>
                                        <th>Property</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th>Availability</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($watchmens as $key => $watchmen)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                <div class="watchmen-table-profile">
                                                    <img
                                                        class="watchmen-table-profile__image"
                                                        src="{{ $watchmen->image ? asset($watchmen->image) : asset('assets/images/avatar.png') }}"
                                                        alt="{{ $watchmen->name ?? 'Watchman' }}">
                                                </div>
                                            </td>
                                            <td>
                                                <span class="watchmen-property-pill">{{ $watchmen->property?->name ?? 'Not assigned' }}</span>
                                            </td>
                                            <td>
                                                <div class="watchmen-cell-main">
                                                    <strong>{{ $watchmen->name ?? '-' }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="watchmen-contact-text">{{ $watchmen->email ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span class="watchmen-contact-text">{{ $watchmen->phone_number ?? '-' }}</span>
                                            </td>
                                            <td>
                                                @if($watchmen['active'] == 1)
                                                    <a class="updateWatchmenStatus watchmen-status-toggle watchmen-status-toggle--active"
                                                        id="watchmen-{{ $watchmen['id'] }}"
                                                        watchmen_id="{{ $watchmen['id'] }}"
                                                        href="javascript:void(0)">
                                                        <i class="fas fa-toggle-on" status="Active"></i>
                                                        <span>Active</span>
                                                    </a>
                                                @else
                                                    <a class="updateWatchmenStatus watchmen-status-toggle watchmen-status-toggle--inactive"
                                                        id="watchmen-{{ $watchmen['id'] }}"
                                                        watchmen_id="{{ $watchmen['id'] }}"
                                                        href="javascript:void(0)">
                                                        <i class="fas fa-toggle-off" status="Inactive"></i>
                                                        <span>Inactive</span>
                                                    </a>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="watchmen-action-group">
                                                    <a href="{{ route('watchmen.edit', encrypt($watchmen['id'])) }}"
                                                        class="watchmen-action-btn watchmen-action-btn--edit"
                                                        title="Edit Watchman">
                                                        <i class="fa-solid fa-pencil"></i>
                                                    </a>
                                                    <a href="javascript:void(0)"
                                                        record="watchmen/delete"
                                                        record_id="{{ encrypt($watchmen['id']) }}"
                                                        class="confirmDelete watchmen-action-btn watchmen-action-btn--delete"
                                                        name="Delete Watchmen"
                                                        title="Delete Watchmen">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8">
                                                <div class="watchmen-list-empty">
                                                    <i class="fa-solid fa-user-shield"></i>
                                                    <h4>No watchmen found</h4>
                                                    <p>Create the first watchman profile to start assigning staff to properties.</p>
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
