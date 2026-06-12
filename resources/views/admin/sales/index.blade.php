@extends('admin.layouts.master')
@section('content')
@php
    $withPhotoCount = $salesRepresentatives->filter(fn ($salesRepresentative) => ! empty($salesRepresentative->image))->count();
    $contactReadyCount = $salesRepresentatives->filter(fn ($salesRepresentative) => ! empty($salesRepresentative->email) && ! empty($salesRepresentative->phone_number))->count();
    $recentlyAddedCount = $salesRepresentatives->filter(function ($salesRepresentative) {
        return $salesRepresentative->created_at && $salesRepresentative->created_at->gte(now()->subDays(30));
    })->count();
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
            <div class="sales-list-shell">
                <div class="sales-list-hero">
                    <div class="sales-list-hero__content">
                        <span class="sales-list-eyebrow">Sales Desk</span>
                        <h2>{{ $common['title'] }}</h2>
                        <p>Manage the sales team directory, keep profile records current, and make onboarding status easy to scan for daily operations.</p>
                    </div>
                    <div class="sales-list-hero__actions">
                        <a href="{{ route('sales.create') }}" class="btn btn-primary sales-list-add-btn">
                            <i class="fa-solid fa-plus"></i>
                            <span>Add Representative</span>
                        </a>
                    </div>
                </div>

                <div class="sales-list-stats">
                    <div class="sales-list-stat-card">
                        <span class="sales-list-stat-card__label">Total Team</span>
                        <strong>{{ $salesRepresentatives->count() }}</strong>
                        <p>Sales representatives currently in the admin directory.</p>
                    </div>
                    <div class="sales-list-stat-card">
                        <span class="sales-list-stat-card__label">Profiles With Photo</span>
                        <strong>{{ $withPhotoCount }}</strong>
                        <p>Records with a visible profile image already uploaded.</p>
                    </div>
                    <div class="sales-list-stat-card">
                        <span class="sales-list-stat-card__label">Contact Ready</span>
                        <strong>{{ $contactReadyCount }}</strong>
                        <p>Profiles with both email and phone number available.</p>
                    </div>
                    <div class="sales-list-stat-card">
                        <span class="sales-list-stat-card__label">Added Recently</span>
                        <strong>{{ $recentlyAddedCount }}</strong>
                        <p>Team members created in the last 30 days.</p>
                    </div>
                </div>

                <div class="card sales-list-card">
                    <div class="card-header sales-list-card__header">
                        <div>
                            <h3>Representative Directory</h3>
                            <p>Review contact details, onboarding media, and make quick changes from one organized list.</p>
                        </div>
                    </div>

                    <div class="card-body sales-list-card__body">
                        @if(Session::has('success_message'))
                            <div class="alert alert-success alert-dismissible fade show" id="validation-alert" role="alert">
                                <strong>Success:</strong> {{ Session::get('success_message') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="sales-table-wrap">
                            <table id="vehicle" class="table table-hover sales-list-table">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Profile</th>
                                        <th>Representative</th>
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th>Added On</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($salesRepresentatives as $key => $value)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                <div class="sales-table-profile">
                                                    <img
                                                        class="sales-table-profile__image"
                                                        src="{{ $value->image ? asset($value->image) : asset('assets/images/avatar.png') }}"
                                                        alt="{{ $value->name ?? 'Sales representative' }}">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="sales-cell-main">
                                                    <strong>{{ $value->name ?? '-' }}</strong>
                                                    <span>Sales Representative</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="sales-contact-text">{{ $value->email ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span class="sales-contact-text">{{ $value->phone_number ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span class="sales-date-chip">
                                                    <i class="fa-regular fa-calendar-check"></i>
                                                    <span>{{ $value->created_at ? $value->created_at->format('d M Y') : '-' }}</span>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="sales-action-group">
                                                    <a href="{{ route('sales.edit', encrypt($value['id'])) }}"
                                                        class="sales-action-btn sales-action-btn--edit"
                                                        title="Edit Sales Representative">
                                                        <i class="fa-solid fa-pencil"></i>
                                                    </a>
                                                    <a href="javascript:void(0)"
                                                        record="sales/delete"
                                                        record_id="{{ encrypt($value['id']) }}"
                                                        class="confirmDelete sales-action-btn sales-action-btn--delete"
                                                        name="Delete Sales Representative"
                                                        title="Delete Sales Representative">
                                                        <i class="fa-solid fa-trash"></i>
                                                        <input type="hidden" id="rootUrl" value="{{ config('app.url') }}">
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7">
                                                <div class="sales-list-empty">
                                                    <i class="fa-solid fa-user-tie"></i>
                                                    <h4>No sales representatives found</h4>
                                                    <p>Add the first team member to start building your sales operations directory.</p>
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
