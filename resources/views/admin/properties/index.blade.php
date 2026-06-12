@extends('admin.layouts.master')
@section('content')
@php
    $propertyTypeCount = $properties->pluck('category_name')->filter()->unique()->count();
    $propertyLocationCount = $properties->pluck('property_location')->filter()->unique()->count();
    $namedPropertyCount = $properties->pluck('name')->filter()->count();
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
            <div class="property-list-shell">
                <div class="property-list-hero">
                    <div class="property-list-hero__content">
                        <span class="property-list-eyebrow">Portfolio View</span>
                        <h2>{{ $common['title'] }}</h2>
                        <p>Browse your property portfolio, review category coverage, and quickly scan where each listing is located.</p>
                    </div>
                    <div class="property-list-hero__actions">
                        <a href="{{ route('properties.create') }}" class="btn btn-primary property-list-add-btn">
                            <i class="fa-solid fa-plus"></i>
                            <span>Add Property</span>
                        </a>
                    </div>
                </div>

                <div class="property-list-stats">
                    <div class="property-list-stat-card">
                        <span class="property-list-stat-card__label">Total Properties</span>
                        <strong>{{ $properties->count() }}</strong>
                        <p>Listings currently available in your portfolio.</p>
                    </div>
                    <div class="property-list-stat-card">
                        <span class="property-list-stat-card__label">Property Types</span>
                        <strong>{{ $propertyTypeCount }}</strong>
                        <p>Distinct categories represented across properties.</p>
                    </div>
                    <div class="property-list-stat-card">
                        <span class="property-list-stat-card__label">Locations Covered</span>
                        <strong>{{ $propertyLocationCount }}</strong>
                        <p>Unique places where properties are currently listed.</p>
                    </div>
                    <div class="property-list-stat-card">
                        <span class="property-list-stat-card__label">Named Listings</span>
                        <strong>{{ $namedPropertyCount }}</strong>
                        <p>Properties with active names visible in the system.</p>
                    </div>
                </div>

                <div class="card property-list-card">
                    <div class="card-header property-list-card__header">
                        <div>
                            <h3>Property Directory</h3>
                            <p>Review all properties by type, name, and location.</p>
                        </div>
                    </div>

                    <div class="card-body property-list-card__body">
                        @if(Session::has('success_message'))
                            <div class="alert alert-success alert-dismissible fade show" id="validation-alert" role="alert">
                                <strong>Success:</strong> {{ Session::get('success_message') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="property-table-wrap">
                            <table id="categories" class="table table-hover property-list-table">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Property Type</th>
                                        <th>Property Name</th>
                                        <th>Location</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($properties as $key => $value)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                <span class="property-type-pill">{{ $value->category_name ?: 'Not specified' }}</span>
                                            </td>
                                            <td>
                                                <div class="property-cell-main">
                                                    <span class="property-cell-main__icon"><i class="fa-solid fa-building"></i></span>
                                                    <div>
                                                        <strong>{{ $value->name ?: '-' }}</strong>
                                                        <small>Portfolio listing</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="property-location-chip">
                                                    <i class="fa-solid fa-location-dot"></i>
                                                    <span>{{ $value->property_location ?: 'Location not added' }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4">
                                                <div class="property-list-empty">
                                                    <i class="fa-solid fa-city"></i>
                                                    <h4>No properties found</h4>
                                                    <p>Add your first property to start organizing the portfolio and assigning staff.</p>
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
