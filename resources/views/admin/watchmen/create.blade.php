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
                        <li class="breadcrumb-item"><a href="{{ route('watchmen.index') }}">Watchmen</a></li>
                        <li class="breadcrumb-item active">{{ $common['title'] }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="watchmen-create-shell">
                <div class="watchmen-create-hero">
                    <div>
                        <span class="watchmen-create-eyebrow">Team Onboarding</span>
                        <h2>{{ $common['heading_title'] }}</h2>
                        <p>Set up a new watchman profile with property assignment, contact details, login access, and an optional photo.</p>
                    </div>
                    <div class="watchmen-create-hero__meta">
                        <div class="watchmen-create-stat">
                            <span class="watchmen-create-stat__label">Required fields</span>
                            <strong>Property, name, email, password</strong>
                        </div>
                        <div class="watchmen-create-stat">
                            <span class="watchmen-create-stat__label">Access ready</span>
                            <strong>Credentials created on submit</strong>
                        </div>
                    </div>
                </div>

                <form action="{{ route('watchmen.store') }}" name="watchmen" id="main" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card watchmen-form-card">
                                <div class="card-body">
                                    <div class="watchmen-form-section">
                                        <div class="watchmen-form-section__head">
                                            <h3>Assignment & Contact</h3>
                                            <p>Connect this watchman to a property and capture the main contact details.</p>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('property_id') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Select Property*</label>
                                                    <select class="form-control watchmen-input" id="property_id" name="property_id">
                                                        <option value="">Select Property</option>
                                                        @foreach($properties as $property)
                                                            <option value="{{ $property->id }}" {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                                                {{ $property->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="watchmen-field-note">Only properties without an assigned watchman appear here.</small>
                                                    @error('property_id')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('name') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Name*</label>
                                                    <input
                                                        class="form-control watchmen-input {{ $errors->has('name') ? 'form-control-danger' : '' }}"
                                                        name="name"
                                                        type="text"
                                                        value="{{ old('name') }}"
                                                        placeholder="Enter watchman name"
                                                        autocomplete="name">
                                                    @error('name')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('email') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Email*</label>
                                                    <input
                                                        class="form-control watchmen-input {{ $errors->has('email') ? 'form-control-danger' : '' }}"
                                                        name="email"
                                                        type="email"
                                                        value="{{ old('email') }}"
                                                        placeholder="Enter email address"
                                                        autocomplete="email">
                                                    @error('email')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('phone_number') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Phone Number</label>
                                                    <input
                                                        class="form-control watchmen-input {{ $errors->has('phone_number') ? 'form-control-danger' : '' }}"
                                                        name="phone_number"
                                                        type="text"
                                                        value="{{ old('phone_number') }}"
                                                        placeholder="+91-XXXXXXXXXX"
                                                        autocomplete="tel">
                                                    <small class="watchmen-field-note">Use the number the staff member can access regularly.</small>
                                                    @error('phone_number')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="watchmen-form-divider"></div>

                                    <div class="watchmen-form-section">
                                        <div class="watchmen-form-section__head">
                                            <h3>Login Access</h3>
                                            <p>Create initial credentials for the watchman dashboard.</p>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-0 {{ $errors->has('password') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Password*</label>
                                                    <input
                                                        class="form-control watchmen-input {{ $errors->has('password') ? 'form-control-danger' : '' }}"
                                                        name="password"
                                                        type="password"
                                                        value="{{ old('password') }}"
                                                        placeholder="Create password"
                                                        autocomplete="new-password">
                                                    <small class="watchmen-field-note">Choose a password the user can change after first login.</small>
                                                    @error('password')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-0 {{ $errors->has('confirm_password') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Confirm Password*</label>
                                                    <input
                                                        class="form-control watchmen-input {{ $errors->has('confirm_password') ? 'form-control-danger' : '' }}"
                                                        name="confirm_password"
                                                        type="text"
                                                        value="{{ old('confirm_password') }}"
                                                        placeholder="Re-enter password"
                                                        autocomplete="new-password">
                                                    @error('confirm_password')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="card watchmen-aside-card">
                                <div class="card-body">
                                    <div class="watchmen-upload-panel">
                                        <div class="watchmen-upload-panel__header">
                                            <span class="watchmen-upload-badge">Photo</span>
                                            <h3>Profile Preview</h3>
                                            <p>Add an image to make staff records easier to scan in the dashboard.</p>
                                        </div>

                                        <div class="watchmen-avatar-frame">
                                            <img
                                                class="watchmen-avatar-frame__image"
                                                id="image_1"
                                                src="{{ asset('assets/images/avatar.png') }}"
                                                alt="Watchman preview">
                                        </div>

                                        <div class="form-group mb-0 {{ $errors->has('image') ? 'has-danger' : '' }}">
                                            <label class="watchmen-upload-dropzone" for="image">
                                                <span class="watchmen-upload-dropzone__icon"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                                                <span class="watchmen-upload-dropzone__title">Upload profile image</span>
                                                <span class="watchmen-upload-dropzone__hint">PNG, JPG, JPEG or SVG</span>
                                            </label>
                                            <input
                                                id="image"
                                                type="file"
                                                name="image"
                                                accept="image/*"
                                                class="d-none {{ $errors->has('image') ? 'form-control-danger' : '' }}"
                                                onchange="loadFile(event, 'image_1')">
                                            @error('image')
                                                <div class="col-form-alert-label">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="watchmen-tips-card">
                                        <h4>Quick checklist</h4>
                                        <ul class="watchmen-tips-list">
                                            <li>Assign the correct property before submitting.</li>
                                            <li>Use an email address the watchman can access.</li>
                                            <li>Share the generated password securely after creation.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="watchmen-form-actions">
                        <a href="{{ route('watchmen.index') }}" class="btn watchmen-btn-secondary">Back to list</a>
                        <button type="submit" value="submit" class="btn btn-primary watchmen-btn-primary">{{ $common['button'] }}</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

@push('script')
<script>
    function loadFile(event, imageId) {
        var image = document.getElementById(imageId);

        if (event.target.files && event.target.files[0]) {
            image.src = URL.createObjectURL(event.target.files[0]);
            image.onload = function () {
                URL.revokeObjectURL(image.src);
            };
        }
    }

    $(document).ready(function () {
        $('#property_id').select2({
            placeholder: 'Select Property',
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endpush
@endsection
