@extends('admin.layouts.master')
@section('content')
@php
    $currentImages = old('existing_images', $maintenanceIssue->images ?? []);
    $imageCount = is_array($currentImages) ? count($currentImages) : 0;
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
                        <li class="breadcrumb-item"><a href="{{ url('watchmen/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('maintenance-issue.index') }}">Maintenance Issue</a></li>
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
                        <span class="maintenance-form-eyebrow">Issue Update</span>
                        <h2>{{ $common['heading_title'] }}</h2>
                        <p>Refine the issue details, refresh supporting photos, and keep the report accurate while admin continues to manage workflow status.</p>
                    </div>
                    <div class="maintenance-form-hero__meta">
                        <div class="maintenance-form-stat">
                            <span class="maintenance-form-stat__label">Current priority</span>
                            <strong>{{ ucfirst($maintenanceIssue->priority ?? 'low') }}</strong>
                        </div>
                        <div class="maintenance-form-stat">
                            <span class="maintenance-form-stat__label">Photos on file</span>
                            <strong>{{ $imageCount }}</strong>
                        </div>
                    </div>
                </div>

                <form action="{{ route('maintenance-issue.update', encrypt($maintenanceIssue->id)) }}" name="maintenance_issue" id="main" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card maintenance-form-card">
                                <div class="card-body">
                                    <div class="maintenance-form-section">
                                        <div class="maintenance-form-section__head">
                                            <h3>Issue Details</h3>
                                            <p>Update the record so the issue description, property mapping, and severity reflect the latest on-ground situation.</p>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-4 {{ $errors->has('property_id') ? 'has-danger' : '' }}">
                                                    <label class="col-form-label">Select Property*</label>
                                                    <select class="form-control maintenance-form-input" id="property_id" name="property_id">
                                                        <option value="">Select Property</option>
                                                        @foreach($properties as $property)
                                                            <option value="{{ $property->id }}" {{ old('property_id', $maintenanceIssue->property_id) == $property->id ? 'selected' : '' }}>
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
                                                        value="{{ old('title', $maintenanceIssue->title) }}"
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
                                                        <option value="major" {{ old('maintenance_type', $maintenanceIssue->maintenance_type) == 'major' ? 'selected' : '' }}>Major</option>
                                                        <option value="minor" {{ old('maintenance_type', $maintenanceIssue->maintenance_type) == 'minor' ? 'selected' : '' }}>Minor</option>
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
                                                        <option value="low" {{ old('priority', $maintenanceIssue->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                                        <option value="medium" {{ old('priority', $maintenanceIssue->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                                        <option value="high" {{ old('priority', $maintenanceIssue->priority) == 'high' ? 'selected' : '' }}>High</option>
                                                        <option value="urgent" {{ old('priority', $maintenanceIssue->priority) == 'urgent' ? 'selected' : '' }}>Urgent</option>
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
                                                        placeholder="Update the issue notes with the latest observations, attempted fixes, or visible changes.">{{ old('description', $maintenanceIssue->description) }}</textarea>
                                                    <small class="maintenance-form-note">Use this space to capture what changed since the issue was first reported.</small>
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
                                            <p>Status remains visible here for context, but only admin can change it.</p>
                                        </div>

                                        <div class="maintenance-status-callout">
                                            <div>
                                                <span class="maintenance-status-callout__label">Current maintenance status</span>
                                                <strong>{{ ucwords(str_replace('_', ' ', $maintenanceIssue->status ?? 'pending')) }}</strong>
                                            </div>
                                            <span class="status-badge status-badge--{{ str_replace('_', '-', $maintenanceIssue->status ?? 'pending') }}">
                                                {{ ucwords(str_replace('_', ' ', $maintenanceIssue->status ?? 'pending')) }}
                                            </span>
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
                                            <span class="maintenance-upload-badge">Gallery</span>
                                            <h3>Issue Images</h3>
                                            <p>Keep the gallery current by adding new photos alongside the images already attached to this report.</p>
                                        </div>

                                        <div class="maintenance-upload-preview maintenance-upload-preview--compact">
                                            <div class="maintenance-upload-preview__icon">
                                                <i class="fa-solid fa-images"></i>
                                            </div>
                                            <strong id="maintenance-upload-count">{{ $imageCount }} existing file(s)</strong>
                                            <span>New uploads will be added to the current gallery</span>
                                        </div>

                                        <div class="form-group mb-0 {{ $errors->has('images') || $errors->has('images.*') ? 'has-danger' : '' }}">
                                            <label class="maintenance-upload-dropzone" for="images">
                                                <span class="maintenance-upload-dropzone__icon"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                                                <span class="maintenance-upload-dropzone__title">Add more images</span>
                                                <span class="maintenance-upload-dropzone__hint">Select one or many additional files</span>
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

                                    <div class="maintenance-existing-gallery">
                                        <div class="maintenance-existing-gallery__head">
                                            <h4>Existing Images</h4>
                                            <span>{{ $imageCount }} file(s)</span>
                                        </div>

                                        <div class="maintenance-existing-gallery__grid">
                                            @forelse($currentImages as $image)
                                                <div class="maintenance-existing-gallery__item">
                                                    <div class="maintenance-existing-gallery__thumb">
                                                        <img src="{{ asset($image) }}" alt="Maintenance image">
                                                    </div>
                                                    <p>{{ basename($image) }}</p>
                                                    <input type="hidden" name="existing_images[]" value="{{ $image }}">
                                                </div>
                                            @empty
                                                <div class="maintenance-existing-gallery__empty">
                                                    <i class="fa-regular fa-image"></i>
                                                    <span>No existing images found for this maintenance issue.</span>
                                                </div>
                                            @endforelse
                                        </div>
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
            $('#maintenance-upload-count').text(fileCount ? fileCount + ' new file(s) selected' : '{{ $imageCount }} existing file(s)');
        });
    });
</script>
@endpush
@endsection
