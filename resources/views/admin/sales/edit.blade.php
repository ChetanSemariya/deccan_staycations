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
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">{{ $common['title'] }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="sales-form-shell">
                <div class="sales-form-hero">
                    <div class="sales-form-hero__content">
                        <span class="sales-form-eyebrow">Profile Update</span>
                        <h2>{{ $common['heading_title'] }}</h2>
                        <p>Refresh the representative’s contact details, profile image, and account credentials from one focused update screen.</p>
                    </div>
                    <div class="sales-form-hero__meta">
                        <div class="sales-form-stat">
                            <span class="sales-form-stat__label">Current email</span>
                            <strong>{{ $salesRepresentative->email ?? 'Not set' }}</strong>
                        </div>
                        <div class="sales-form-stat">
                            <span class="sales-form-stat__label">Contact number</span>
                            <strong>{{ $salesRepresentative->phone_number ?? 'Not set' }}</strong>
                        </div>
                    </div>
                </div>

                <form action="{{ route('sales.update', encrypt($salesRepresentative->id)) }}" name="Sales Representative" id="main" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card sales-form-card">
                                <div class="card-body">
                                    <div class="sales-form-section">
                                        <div class="sales-form-section__head">
                                            <h3>Representative Details</h3>
                                            <p>Keep the directory information current so admin and team members always see accurate contact records.</p>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('name') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Name*</label>
                                                    <input
                                                        class="form-control sales-form-input {{ $errors->has('name') ? 'form-control-danger' : '' }}"
                                                        name="name"
                                                        type="text"
                                                        value="{{ old('name', $salesRepresentative->name) }}"
                                                        placeholder="Enter full name"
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
                                                        class="form-control sales-form-input {{ $errors->has('email') ? 'form-control-danger' : '' }}"
                                                        name="email"
                                                        type="email"
                                                        value="{{ old('email', $salesRepresentative->email) }}"
                                                        placeholder="Enter work email"
                                                        autocomplete="email">
                                                    @error('email')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-0 {{ $errors->has('phone_number') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Phone Number*</label>
                                                    <input
                                                        class="form-control sales-form-input {{ $errors->has('phone_number') ? 'form-control-danger' : '' }}"
                                                        name="phone_number"
                                                        type="text"
                                                        value="{{ old('phone_number', $salesRepresentative->phone_number) }}"
                                                        placeholder="+91-XXXXXXXXXX"
                                                        autocomplete="tel">
                                                    <small class="sales-form-note">Update this whenever the representative’s active business number changes.</small>
                                                    @error('phone_number')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="sales-form-divider"></div>

                                    <div class="sales-form-section">
                                        <div class="sales-form-section__head">
                                            <h3>Credential Update</h3>
                                            <p>Leave the password fields blank if no login reset is needed for this representative.</p>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('password') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Password</label>
                                                    <input
                                                        class="form-control sales-form-input {{ $errors->has('password') ? 'form-control-danger' : '' }}"
                                                        name="password"
                                                        type="password"
                                                        value="{{ old('password') }}"
                                                        placeholder="Enter new password"
                                                        autocomplete="new-password">
                                                    @error('password')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-0 {{ $errors->has('confirm_password') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Confirm Password</label>
                                                    <input
                                                        class="form-control sales-form-input {{ $errors->has('confirm_password') ? 'form-control-danger' : '' }}"
                                                        name="confirm_password"
                                                        type="password"
                                                        value="{{ old('confirm_password') }}"
                                                        placeholder="Confirm new password"
                                                        autocomplete="new-password">
                                                    <small class="sales-form-note">Only fill these in when you want to replace the current login password.</small>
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
                            <div class="card sales-form-aside">
                                <div class="card-body">
                                    <div class="sales-upload-panel">
                                        <div class="sales-upload-panel__header">
                                            <span class="sales-upload-badge">Photo</span>
                                            <h3>Current Profile Image</h3>
                                            <p>Preview the existing team photo and replace it only when the representative needs an updated profile image.</p>
                                        </div>

                                        <div class="sales-avatar-frame">
                                            <img
                                                class="sales-avatar-frame__image"
                                                id="image_1"
                                                src="{{ $salesRepresentative->image ? asset($salesRepresentative->image) : asset('assets/images/avatar.png') }}"
                                                alt="Sales representative preview">
                                        </div>

                                        <div class="sales-upload-caption">
                                            The current image stays in place until you select and save a replacement.
                                        </div>

                                        <div class="form-group mb-0 {{ $errors->has('image') ? 'has-danger' : '' }}">
                                            <label class="sales-upload-dropzone" for="image">
                                                <span class="sales-upload-dropzone__icon"><i class="fa-solid fa-arrows-rotate"></i></span>
                                                <span class="sales-upload-dropzone__title">Replace profile image</span>
                                                <span class="sales-upload-dropzone__hint">PNG, JPG, JPEG or SVG</span>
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

                                    <div class="sales-tips-card">
                                        <h4>Update checklist</h4>
                                        <ul class="sales-tips-list">
                                            <li>Keep email and phone fields aligned with the representative’s active work contact.</li>
                                            <li>Use password reset only when access needs to change.</li>
                                            <li>Refresh the photo when the current image is outdated or unclear.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="sales-form-actions">
                        <a href="{{ route('sales.index') }}" class="btn sales-btn-secondary">Back to list</a>
                        <button type="submit" value="submit" class="btn btn-primary sales-btn-primary">{{ $common['button'] }}</button>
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
</script>
@endpush
@endsection
