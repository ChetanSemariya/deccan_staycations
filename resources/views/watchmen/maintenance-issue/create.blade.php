@extends('admin.layouts.master')
@section('content')
@php
    $propertyCount = $properties->count();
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
                        <li class="breadcrumb-item"><a href="{{ url('watchmen/dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">{{ $common['title'] }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="maintenance-form-shell">
                <div class="maintenance-form-hero">
                    <div class="maintenance-form-hero__content">
                        <span class="maintenance-form-eyebrow">Issue Reporting</span>
                        <h2>{{ $common['heading_title'] }}</h2>
                        <p>Log a maintenance problem with clear details, urgency, and photo evidence so the admin team can triage it quickly.</p>
                    </div>
                    <div class="maintenance-form-hero__meta">
                        <div class="maintenance-form-stat">
                            <span class="maintenance-form-stat__label">Assigned properties</span>
                            <strong>{{ $propertyCount }}</strong>
                        </div>
                        <div class="maintenance-form-stat">
                            <span class="maintenance-form-stat__label">Default status</span>
                            <strong>Pending review</strong>
                        </div>
                    </div>
                </div>

                <form action="{{ route('maintenance-issue.store') }}" name="maintenance_issue" id="main" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card maintenance-form-card">
                                <div class="card-body">
                                    <div class="maintenance-form-section">
                                        <div class="maintenance-form-section__head">
                                            <h3>Issue Details</h3>
                                            <p>Describe what went wrong, where it happened, and how urgent it is for on-site operations.</p>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('property_id') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Select Property*</label>
                                                    <select class="form-control maintenance-form-input" id="property_id" name="property_id">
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
                                                <div class="form-group mb-4 {{ $errors->has('title') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Title*</label>
                                                    <input
                                                        class="form-control maintenance-form-input {{ $errors->has('title') ? 'form-control-danger' : '' }}"
                                                        name="title"
                                                        type="text"
                                                        value="{{ old('title') }}"
                                                        placeholder="Example: Water leakage in kitchen ceiling">
                                                    @error('title')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('maintenance_type') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Maintenance Type*</label>
                                                    <select class="form-control maintenance-form-input" id="maintenance_type" name="maintenance_type">
                                                        <option value="major" {{ old('maintenance_type') == 'major' ? 'selected' : '' }}>Major</option>
                                                        <option value="minor" {{ old('maintenance_type') == 'minor' ? 'selected' : '' }}>Minor</option>
                                                    </select>
                                                    @error('maintenance_type')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('priority') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Priority*</label>
                                                    <select class="form-control maintenance-form-input" id="priority" name="priority">
                                                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                                        <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                                        <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                                    </select>
                                                    @error('priority')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="form-group mb-0 {{ $errors->has('description') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Description*</label>
                                                    <textarea
                                                        class="form-control maintenance-form-input maintenance-form-textarea {{ $errors->has('description') ? 'form-control-danger' : '' }}"
                                                        name="description"
                                                        rows="5"
                                                        placeholder="Include what you observed, when it started, and anything that could help the maintenance team diagnose it faster.">{{ old('description') }}</textarea>
                                                    <small class="maintenance-form-note">A clear description helps the admin team prioritize and assign the right fix faster.</small>
                                                    @error('description')
                                                        <div class="col-form-alert-label">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="maintenance-form-divider"></div>

                                    <div class="maintenance-form-section">
                                        <div class="maintenance-form-section__head">
                                            <h3>Workflow Notes</h3>
                                            <p>Status is controlled by admin after the issue is submitted and reviewed.</p>
                                        </div>

                                        <div class="maintenance-status-callout">
                                            <div>
                                                <span class="maintenance-status-callout__label">Current submission state</span>
                                                <strong>Pending</strong>
                                            </div>
                                            <span class="status-badge status-badge--pending">Pending</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="card maintenance-form-aside">
                                <div class="card-body">
                                    <div class="maintenance-upload-panel">
                                        <div class="maintenance-upload-panel__header">
                                            <span class="maintenance-upload-badge">Evidence</span>
                                            <h3>Issue Photos</h3>
                                            <p>Upload one or more clear images so the team can understand the problem before visiting the site.</p>
                                        </div>

                                        <div class="maintenance-upload-preview">
                                            <div class="maintenance-upload-preview__icon">
                                                <i class="fa-solid fa-camera-retro"></i>
                                            </div>
                                            <strong id="maintenance-upload-count">No files selected yet</strong>
                                            <span>PNG, JPG, JPEG or SVG up to 2MB each</span>
                                        </div>

                                        <div class="form-group mb-0 {{ $errors->has('images') || $errors->has('images.*') ? 'has-danger' : '' }}">
                                            <label class="maintenance-upload-dropzone" for="images">
                                                <span class="maintenance-upload-dropzone__icon"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                                                <span class="maintenance-upload-dropzone__title">Upload issue images</span>
                                                <span class="maintenance-upload-dropzone__hint">Select multiple files if needed</span>
                                            </label>
                                            <input
                                                id="images"
                                                type="file"
                                                name="images[]"
                                                accept=".jpg,.jpeg,.png,.svg"
                                                multiple
                                                class="d-none {{ $errors->has('images') || $errors->has('images.*') ? 'form-control-danger' : '' }}">
                                            @error('images')
                                                <div class="col-form-alert-label">{{ $message }}</div>
                                            @enderror
                                            @error('images.*')
                                                <div class="col-form-alert-label">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="maintenance-tips-card">
                                        <h4>Before you submit</h4>
                                        <ul class="maintenance-tips-list">
                                            <li>Use a title that identifies the issue and location quickly.</li>
                                            <li>Mark `Urgent` only when it affects safety or immediate guest operations.</li>
                                            <li>Attach photos that clearly show the damaged area or fault.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="maintenance-form-actions">
                        <a href="{{ route('maintenance-issue.index') }}" class="btn maintenance-btn-secondary">Back to list</a>
                        <button type="submit" value="submit" class="btn btn-primary maintenance-btn-primary">{{ $common['button'] }}</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@push('script')
<script>
    $(document).ready(function () {
        $('#property_id').select2({
            placeholder: 'Select Property',
            allowClear: false,
            width: '100%'
        });

        $('#images').on('change', function () {
            var fileCount = this.files ? this.files.length : 0;
            $('#maintenance-upload-count').text(fileCount ? fileCount + ' file(s) selected' : 'No files selected yet');
        });
    });
</script>
@endpush
@endsection
