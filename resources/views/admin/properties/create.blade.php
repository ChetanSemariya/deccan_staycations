@extends('admin.layouts.master')
@section('content')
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
                        <li class="breadcrumb-item"><a href="{{ route('properties.index') }}">Properties</a></li>
                        <li class="breadcrumb-item active">{{ $common['title'] }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="property-create-shell">
                <div class="property-create-hero">
                    <div class="property-create-hero__content">
                        <span class="property-create-eyebrow">Portfolio Setup</span>
                        <h2>{{ $common['heading_title'] }}</h2>
                        <p>Create a new property record for your portfolio so it can be organized, listed, and later assigned across your operations workflow.</p>
                    </div>
                    <div class="property-create-hero__meta">
                        <div class="property-create-stat">
                            <span class="property-create-stat__label">Required now</span>
                            <strong>Property name</strong>
                        </div>
                        <div class="property-create-stat">
                            <span class="property-create-stat__label">Next step</span>
                            <strong>Expand details in future updates</strong>
                        </div>
                    </div>
                </div>

                <form action="{{ route('properties.store') }}" name="name" id="main" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card property-create-card">
                                <div class="card-body">
                                    <div class="property-create-section">
                                        <div class="property-create-section__head">
                                            <h3>Property Basics</h3>
                                            <p>Start the record with a clear name that makes the listing easy to identify across the dashboard.</p>
                                        </div>

                                        <div class="form-group mb-0 {{ $errors->has('name') ? 'has-danger' : '' }}">
                                            <label class="col-form-label">Property Name*</label>
                                            <input
                                                class="form-control property-create-input {{ $errors->has('name') ? 'form-control-danger' : '' }}"
                                                name="name"
                                                type="text"
                                                value="{{ old('name') }}"
                                                placeholder="Enter property name"
                                                autocomplete="off">
                                            <small class="property-create-note">Use the public-facing or operational name your team recognizes immediately.</small>
                                            @error('name')
                                                <div class="col-form-alert-label">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="card property-create-aside">
                                <div class="card-body">
                                    <div class="property-create-highlight">
                                        <span class="property-create-highlight__badge">Quick tip</span>
                                        <h3>Name for clarity</h3>
                                        <p>Choose a property name that is easy to recognize in guest records, watchman assignment screens, and reports.</p>
                                    </div>

                                    <div class="property-create-icon-panel">
                                        <div class="property-create-icon-panel__mark">
                                            <i class="fa-solid fa-building-circle-check"></i>
                                        </div>
                                        <h4>Good names are specific</h4>
                                        <p>Examples: `Casa Nova 3BHK`, `Palm Residency Villa 2`, or `Skyline Executive Suite`.</p>
                                    </div>

                                    <div class="property-create-checklist">
                                        <h4>Before saving</h4>
                                        <ul class="property-create-checklist__list">
                                            <li>Check the spelling of the property name.</li>
                                            <li>Avoid duplicate or overly generic names.</li>
                                            <li>Use a format your staff can search quickly.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="property-create-actions">
                        <a href="{{ route('properties.index') }}" class="btn property-create-btn-secondary">Back to list</a>
                        <button type="submit" value="submit" class="btn btn-primary property-create-btn-primary">{{ $common['button'] }}</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
