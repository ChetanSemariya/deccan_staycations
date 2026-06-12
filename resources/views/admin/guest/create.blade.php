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
                        <li class="breadcrumb-item"><a href="{{ route('guest.index') }}">Guests</a></li>
                        <li class="breadcrumb-item active">{{ $common['title'] }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="guest-form-shell">
                <div class="guest-form-hero">
                    <div class="guest-form-hero__content">
                        <span class="guest-form-eyebrow">Guest Onboarding</span>
                        <h2>{{ $common['heading_title'] }}</h2>
                        <p>Create a guest stay record with property assignment, contact details, arrival dates, and an optional check-in confirmation status.</p>
                    </div>
                    <div class="guest-form-hero__meta">
                        <div class="guest-form-stat">
                            <span class="guest-form-stat__label">Required details</span>
                            <strong>Property, guest profile, stay dates</strong>
                        </div>
                        <div class="guest-form-stat">
                            <span class="guest-form-stat__label">Operational use</span>
                            <strong>Track arrivals and active stays</strong>
                        </div>
                    </div>
                </div>

                <form action="{{ route('guest.store') }}" name="guest" id="main" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card guest-form-card">
                                <div class="card-body">
                                    <div class="guest-form-section">
                                        <div class="guest-form-section__head">
                                            <h3>Guest Details</h3>
                                            <p>Capture the property assignment and the guest’s primary contact information.</p>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('property_id') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Select Property*</label>
                                                    <select class="form-control guest-form-input" id="property_id" name="property_id">
                                                        <option value="">Select Property</option>
                                                        @foreach($properties as $property)
                                                            <option value="{{ $property->id }}" {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                                                {{ $property->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('property_id')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('name') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Name*</label>
                                                    <input
                                                        class="form-control guest-form-input {{ $errors->has('name') ? 'form-control-danger' : '' }}"
                                                        name="name"
                                                        type="text"
                                                        value="{{ old('name') }}"
                                                        placeholder="Enter guest name"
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
                                                        class="form-control guest-form-input {{ $errors->has('email') ? 'form-control-danger' : '' }}"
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
                                                    <label class="col-form-label">Phone Number*</label>
                                                    <input
                                                        class="form-control guest-form-input {{ $errors->has('phone_number') ? 'form-control-danger' : '' }}"
                                                        name="phone_number"
                                                        type="text"
                                                        value="{{ old('phone_number') }}"
                                                        placeholder="+91-XXXXXXXXXX"
                                                        autocomplete="tel">
                                                    @error('phone_number')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="guest-form-divider"></div>

                                    <div class="guest-form-section">
                                        <div class="guest-form-section__head">
                                            <h3>Stay Schedule</h3>
                                            <p>Set the check-in and check-out dates, then decide whether the guest has already arrived.</p>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('checkIn_date') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Check-In Date*</label>
                                                    <input
                                                        class="form-control guest-form-input {{ $errors->has('checkIn_date') ? 'form-control-danger' : '' }}"
                                                        name="checkIn_date"
                                                        type="date"
                                                        min="{{ now()->toDateString() }}"
                                                        value="{{ old('checkIn_date') }}">
                                                    @error('checkIn_date')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('checkOut_date') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Check-Out Date*</label>
                                                    <input
                                                        class="form-control guest-form-input {{ $errors->has('checkOut_date') ? 'form-control-danger' : '' }}"
                                                        name="checkOut_date"
                                                        type="date"
                                                        min="{{ now()->toDateString() }}"
                                                        value="{{ old('checkOut_date') }}">
                                                    @error('checkOut_date')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-0 {{ $errors->has('is_guest_checked_in') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Is Guest Checked In*</label>
                                                    <select class="form-control guest-form-input" name="is_guest_checked_in">
                                                        <option value="0" {{ (string) old('is_guest_checked_in', '0') === '0' ? 'selected' : '' }}>No</option>
                                                        <option value="1" {{ (string) old('is_guest_checked_in') === '1' ? 'selected' : '' }}>Yes</option>
                                                    </select>
                                                    <small class="guest-form-note">Set this to `Yes` only if the guest has already arrived at the property.</small>
                                                    @error('is_guest_checked_in')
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
                            <div class="card guest-form-aside">
                                <div class="card-body">
                                    <div class="guest-upload-panel">
                                        <div class="guest-upload-panel__header">
                                            <span class="guest-upload-badge">Photo</span>
                                            <h3>Guest Preview</h3>
                                            <p>Add a guest image so teams can identify arriving visitors more quickly in the directory.</p>
                                        </div>

                                        <div class="guest-avatar-frame">
                                            <img
                                                class="guest-avatar-frame__image"
                                                id="image_1"
                                                src="{{ asset('assets/images/avatar.png') }}"
                                                alt="Guest preview">
                                        </div>

                                        <div class="form-group mb-0 {{ $errors->has('image') ? 'has-danger' : '' }}">
                                            <label class="guest-upload-dropzone" for="image">
                                                <span class="guest-upload-dropzone__icon"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                                                <span class="guest-upload-dropzone__title">Upload guest image</span>
                                                <span class="guest-upload-dropzone__hint">PNG, JPG, JPEG or SVG</span>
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

                                    <div class="guest-tips-card">
                                        <h4>Quick checklist</h4>
                                        <ul class="guest-tips-list">
                                            <li>Confirm the property assignment before saving.</li>
                                            <li>Check that the check-out date is after the check-in date.</li>
                                            <li>Use the guest’s active contact details for smoother arrival coordination.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="guest-form-actions">
                        <a href="{{ route('guest.index') }}" class="btn guest-btn-secondary">Back to list</a>
                        <button type="submit" value="submit" class="btn btn-primary guest-btn-primary">{{ $common['button'] }}</button>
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
