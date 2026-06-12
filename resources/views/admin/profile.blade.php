@extends('admin.layouts.master')
@push('styles')
<style>
    .profile-page {
        min-height: calc(100vh - 57px);
        background:
            radial-gradient(circle at top left, rgba(0, 121, 245, 0.14), transparent 32%),
            linear-gradient(180deg, #f4f8ff 0%, #eef3fb 100%);
    }

    .profile-page .content-header {
        padding: 28px 0 10px;
    }

    .profile-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    .profile-hero__title {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .profile-hero__icon {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #4f8ef7 0%, #2f6dde 100%);
        color: #fff;
        font-size: 22px;
        box-shadow: 0 18px 36px rgba(47, 109, 222, 0.22);
    }

    .profile-hero__title h1 {
        margin: 0;
        color: #26344f;
        font-size: 2rem;
        font-weight: 800;
    }

    .profile-hero__title p {
        margin: 6px 0 0;
        color: #6c7d9b;
        font-size: 1rem;
    }

    .profile-breadcrumb {
        margin: 0;
        padding: 12px 18px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.72);
        backdrop-filter: blur(10px);
        box-shadow: 0 14px 30px rgba(48, 73, 120, 0.08);
    }

    .profile-breadcrumb .breadcrumb-item,
    .profile-breadcrumb .breadcrumb-item a {
        font-size: 0.98rem;
        font-weight: 600;
        color: #53637f;
    }

    .profile-breadcrumb .breadcrumb-item.active {
        color: #26344f;
    }

    .profile-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
        color: #94a3bd;
    }

    .profile-shell {
        overflow: hidden;
        border: 1px solid rgba(215, 227, 247, 0.9);
        border-radius: 32px;
        background: rgba(255, 255, 255, 0.92);
        box-shadow: 0 24px 55px rgba(57, 75, 111, 0.12);
    }

    .profile-alert {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 18px;
        padding: 16px 20px;
        border: 0;
        border-radius: 18px;
        box-shadow: 0 10px 24px rgba(29, 43, 73, 0.08);
    }

    .profile-alert__icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .profile-alert strong {
        display: block;
        margin-bottom: 2px;
        font-size: 0.95rem;
    }

    .profile-alert p {
        margin: 0;
        font-size: 0.95rem;
    }

    .profile-alert.alert-success {
        background: linear-gradient(135deg, rgba(61, 191, 120, 0.12), rgba(255, 255, 255, 0.94));
        color: #1d6a43;
    }

    .profile-alert.alert-success .profile-alert__icon {
        background: rgba(61, 191, 120, 0.18);
        color: #1d6a43;
    }

    .profile-alert.alert-danger {
        background: linear-gradient(135deg, rgba(235, 87, 87, 0.12), rgba(255, 255, 255, 0.94));
        color: #a13838;
    }

    .profile-alert.alert-danger .profile-alert__icon {
        background: rgba(235, 87, 87, 0.16);
        color: #a13838;
    }

    .profile-alert .close {
        margin-left: auto;
        padding: 0;
        color: inherit;
        opacity: 0.75;
    }

    .profile-shell__header {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 38px 40px 30px;
        border-bottom: 1px solid #edf2fb;
        background: linear-gradient(135deg, rgba(79, 142, 247, 0.06), rgba(255, 255, 255, 0.96));
    }

    .profile-shell__header-icon {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #4f8ef7 0%, #2f6dde 100%);
        color: #fff;
        font-size: 22px;
        box-shadow: 0 18px 30px rgba(47, 109, 222, 0.18);
    }

    .profile-shell__header h2 {
        margin: 0;
        color: #1f2f4b;
        font-size: 2rem;
        font-weight: 800;
    }

    .profile-shell__header p {
        margin: 8px 0 0;
        color: #6780a7;
        font-size: 1.05rem;
    }

    .profile-form__panel {
        height: 100%;
        padding: 36px 40px 30px;
    }

    .profile-form__panel--inputs {
        border-right: 1px solid #edf2fb;
    }

    .profile-field {
        margin-bottom: 28px;
    }

    .profile-label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
        color: #4f6b97;
        font-size: 0.8rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .profile-label i {
        color: #4f8ef7;
        font-size: 0.95rem;
    }

    .profile-label span {
        color: #eb5757;
    }

    .profile-input {
        height: 60px;
        border: 1px solid #d7e3f7;
        border-radius: 22px;
        padding: 16px 20px;
        color: #20304b;
        font-size: 1.05rem;
        font-weight: 600;
        background: #fff;
        box-shadow: none;
        transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
    }

    .profile-input:focus {
        border-color: #4f8ef7;
        box-shadow: 0 0 0 4px rgba(79, 142, 247, 0.12);
        transform: translateY(-1px);
    }

    .profile-file-input {
        padding: 8px 10px 8px 18px;
        line-height: 1.6;
    }

    .profile-file-input::file-selector-button {
        margin-right: 14px;
        padding: 10px 18px;
        border: 0;
        border-radius: 14px;
        background: linear-gradient(135deg, #edf4ff 0%, #dbe9ff 100%);
        color: #2f6dde;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .profile-file-input:hover::file-selector-button {
        background: linear-gradient(135deg, #e4efff 0%, #d2e2ff 100%);
    }

    .profile-file-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 12px;
        color: #6d7f9e;
        font-size: 0.92rem;
        font-weight: 600;
    }

    .profile-file-meta i {
        color: #7f91b2;
    }

    .profile-note {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 18px;
        padding: 16px 20px;
        border-radius: 18px;
        background: linear-gradient(135deg, #eef4ff 0%, #f7faff 100%);
        color: #667a9c;
        font-size: 0.95rem;
        font-weight: 600;
    }

    .profile-note i {
        color: #6e86ab;
    }

    .profile-preview {
        height: 100%;
        min-height: 100%;
        padding: 8px;
        border: 1px dashed #d6e2f7;
        border-radius: 28px;
        background:
            radial-gradient(circle at top, rgba(79, 142, 247, 0.12), transparent 40%),
            linear-gradient(180deg, #fbfdff 0%, #f4f8ff 100%);
    }

    .profile-preview__inner {
        min-height: 420px;
        height: 100%;
        border-radius: 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 28px;
    }

    .profile-preview__avatar {
        width: 198px;
        height: 198px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 28px;
        background: linear-gradient(135deg, #4f8ef7 0%, #2f6dde 100%);
        color: #fff;
        text-decoration: none !important;
        box-shadow: 0 28px 40px rgba(47, 109, 222, 0.18);
        overflow: hidden;
    }

    .profile-preview__avatar.is-disabled {
        cursor: default;
    }

    img#image_1.profile-preview__image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border: 6px solid #fff;
        border-radius: 50% !important;
        margin-bottom: 0;
        background: #fff;
    }

    .profile-preview__initials {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        border: 6px solid rgba(255, 255, 255, 0.92);
        border-radius: 50%;
        font-size: 4rem;
        font-weight: 800;
        letter-spacing: 0.08em;
    }

    .profile-preview__badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        padding: 12px 18px;
        border-radius: 999px;
        background: #edf3ff;
        color: #5f79a4;
        font-size: 0.98rem;
        font-weight: 700;
    }

    .profile-preview__meta {
        color: #6e82a9;
        font-size: 0.96rem;
        font-weight: 600;
    }

    .profile-preview__link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        color: #2f6dde;
        font-size: 0.95rem;
        font-weight: 700;
    }

    .profile-shell__footer {
        display: flex;
        justify-content: flex-end;
        padding: 20px 40px 34px;
        border-top: 1px solid #edf2fb;
        background: rgba(255, 255, 255, 0.95);
    }

    .profile-submit {
        min-width: 232px;
        height: 56px;
        padding: 14px 28px;
        border: 0;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        background: linear-gradient(135deg, #2e405a 0%, #243347 100%);
        color: #fff;
        font-size: 1.12rem;
        font-weight: 700;
        box-shadow: 0 18px 35px rgba(36, 51, 71, 0.2);
        transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
    }

    .profile-submit:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 24px 35px rgba(36, 51, 71, 0.26);
    }

    .profile-submit:focus {
        color: #fff;
        box-shadow: 0 0 0 4px rgba(46, 64, 90, 0.16);
    }

    .profile-submit:disabled,
    .profile-submit.is-loading {
        opacity: 0.85;
        cursor: not-allowed;
        transform: none;
    }

    @media (max-width: 991.98px) {
        .profile-hero {
            flex-direction: column;
            align-items: flex-start;
        }

        .profile-form__panel--inputs {
            border-right: 0;
            border-bottom: 1px solid #edf2fb;
        }

        .profile-shell__header,
        .profile-form__panel,
        .profile-shell__footer {
            padding-left: 24px;
            padding-right: 24px;
        }

        .profile-preview__inner {
            min-height: 360px;
        }
    }

    @media (max-width: 767.98px) {
        .profile-page .content-header {
            padding-top: 18px;
        }

        .profile-hero__title {
            align-items: flex-start;
        }

        .profile-hero__title h1,
        .profile-shell__header h2 {
            font-size: 1.6rem;
        }

        .profile-shell {
            border-radius: 24px;
        }

        .profile-shell__header {
            align-items: flex-start;
        }

        .profile-preview__avatar {
            width: 168px;
            height: 168px;
        }

        .profile-preview__initials {
            font-size: 3.3rem;
        }

        .profile-shell__footer {
            justify-content: stretch;
        }

        .profile-submit {
            width: 100%;
            min-width: 0;
        }
    }
</style>
@endpush

@section('content')
@php
    $hasProfileImage = !empty($profileUser->image);
    $profileImage = $hasProfileImage ? asset($profileUser->image) : asset('assets/images/avatar.png');
    $currentImageName = $hasProfileImage ? basename($profileUser->image) : 'No file selected';
    $submitLabel = ($common['button'] ?? '') === 'Update' ? 'Update Profile' : ($common['button'] ?? 'Save Changes');

    $nameParts = preg_split('/\s+/', trim($profileUser->name ?? 'User'));
    $profileInitials = '';

    foreach (array_filter($nameParts) as $part) {
        $profileInitials .= strtoupper(substr($part, 0, 1));

        if (strlen($profileInitials) >= 2) {
            break;
        }
    }

    $profileInitials = $profileInitials ?: 'US';
@endphp

<div class="content-wrapper profile-page">
    <section class="content-header">
        <div class="container-fluid">
            <div class="profile-hero">
                <div class="profile-hero__title">
                    <span class="profile-hero__icon">
                        <i class="fa-solid fa-user-gear"></i>
                    </span>
                    <div>
                        <h1>Profile Settings</h1>
                        <p>Manage your {{ $profileRoleLabel }} details and keep the account presentation polished.</p>
                    </div>
                </div>

                <ol class="breadcrumb float-sm-right profile-breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ $homeUrl }}">
                            <i class="fa-solid fa-house mr-1"></i>Home
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="javascript:;">Setting</a></li>
                    <li class="breadcrumb-item active">{{ $common['title'] }}</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="content pb-4">
        <div class="container-fluid">
            @if(Session::has('success_message'))
                <div class="alert alert-success alert-dismissible fade show profile-alert" role="alert">
                    <span class="profile-alert__icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>
                    <div>
                        <strong>Success</strong>
                        <p>{{ Session::get('success_message') }}</p>
                    </div>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(Session::has('error_message'))
                <div class="alert alert-danger alert-dismissible fade show profile-alert" role="alert">
                    <span class="profile-alert__icon">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </span>
                    <div>
                        <strong>Error</strong>
                        <p>{{ Session::get('error_message') }}</p>
                    </div>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="profile-shell">
                <div class="profile-shell__header">
                    <span class="profile-shell__header-icon">
                        <i class="fa-solid fa-id-card"></i>
                    </span>
                    <div>
                        <h2>Edit {{ $profileRoleLabel }} information</h2>
                        <p>Update your personal details and profile image from one place.</p>
                    </div>
                </div>

                <form action="{{ route($profileRoute) }}" name="AdminDetailsForm" id="main" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row no-gutters">
                        <div class="col-lg-6">
                            <div class="profile-form__panel profile-form__panel--inputs">
                                <div class="form-group profile-field {{ $errors->has('name') ? 'has-danger' : '' }}">
                                    <label class="profile-label" for="name">
                                        <i class="fa-solid fa-user"></i>
                                        Full Name <span>*</span>
                                    </label>
                                    <input
                                        class="form-control profile-input {{ $errors->has('name') ? 'form-control-danger' : '' }}"
                                        id="name"
                                        name="name"
                                        type="text"
                                        autocomplete="name"
                                        value="{{ old('name', $profileUser->name) }}"
                                        placeholder="Enter full name">
                                    @error('name')
                                        <div class="col-form-alert-label">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group profile-field {{ $errors->has('email') ? 'has-danger' : '' }}">
                                    <label class="profile-label" for="email">
                                        <i class="fa-solid fa-envelope"></i>
                                        Email Address <span>*</span>
                                    </label>
                                    <input
                                        class="form-control profile-input {{ $errors->has('email') ? 'form-control-danger' : '' }}"
                                        id="email"
                                        name="email"
                                        type="email"
                                        autocomplete="email"
                                        value="{{ old('email', $profileUser->email) }}"
                                        placeholder="Enter email address">
                                    @error('email')
                                        <div class="col-form-alert-label">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group profile-field {{ $errors->has('image') ? 'has-danger' : '' }}">
                                    <label class="profile-label" for="profileImageInput">
                                        <i class="fa-solid fa-camera"></i>
                                        Profile Image
                                    </label>
                                    <input
                                        type="file"
                                        id="profileImageInput"
                                        class="form-control profile-input profile-file-input {{ $errors->has('image') ? 'form-control-danger' : '' }}"
                                        onchange="loadFile(event,'image_1')"
                                        name="image"
                                        accept=".jpg,.jpeg,.png,.svg">
                                    <div class="profile-file-meta">
                                        <i class="fa-solid fa-paperclip"></i>
                                        <span id="profileFileName">{{ $currentImageName }}</span>
                                    </div>
                                    @error('image')
                                        <div class="col-form-alert-label">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <div class="profile-note">
                                        <i class="fa-solid fa-circle-info"></i>
                                        <span>Recommended: use a square image for the cleanest preview. Supported formats: JPG, PNG, SVG.</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="profile-form__panel">
                                <div class="profile-preview">
                                    <div class="profile-preview__inner">
                                        <a
                                            id="profileImageLink"
                                            target="_blank"
                                            href="{{ $profileImage }}"
                                            class="profile-preview__avatar {{ $hasProfileImage ? '' : 'is-disabled' }}">
                                            <img
                                                class="profile-preview__image {{ $hasProfileImage ? '' : 'd-none' }}"
                                                id="image_1"
                                                src="{{ $profileImage }}"
                                                alt="Profile Image">
                                            <span id="profileInitials" class="profile-preview__initials {{ $hasProfileImage ? 'd-none' : '' }}">
                                                {{ $profileInitials }}
                                            </span>
                                        </a>

                                        <span class="profile-preview__badge">
                                            <i class="fa-solid fa-rotate"></i>
                                            Click "{{ $submitLabel }}" to save changes
                                        </span>

                                        <div class="profile-preview__meta">
                                            <p class="mb-1">Your profile photo appears here instantly after selecting a file.</p>
                                            <p class="mb-0">A crisp, professional image helps keep this account looking polished.</p>
                                        </div>

                                        <a href="{{ $profileImage }}" target="_blank" id="profilePreviewLink" class="profile-preview__link {{ $hasProfileImage ? '' : 'd-none' }}">
                                            View full image
                                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="profile-shell__footer">
                        <button type="submit" value="submit" class="btn profile-submit">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>{{ $submitLabel }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@push('script')
<script>
    function loadFile(event, imageId) {
        const image = document.getElementById(imageId);
        const initials = document.getElementById('profileInitials');
        const imageLink = document.getElementById('profileImageLink');
        const previewLink = document.getElementById('profilePreviewLink');
        const selectedFile = event.target.files && event.target.files[0];

        if (!selectedFile || !image) {
            return;
        }

        const objectUrl = URL.createObjectURL(selectedFile);
        image.src = objectUrl;
        image.classList.remove('d-none');

        if (initials) {
            initials.classList.add('d-none');
        }

        if (imageLink) {
            imageLink.href = objectUrl;
            imageLink.classList.remove('is-disabled');
        }

        if (previewLink) {
            previewLink.href = objectUrl;
            previewLink.classList.remove('d-none');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('profileImageInput');
        const fileName = document.getElementById('profileFileName');
        const profileForm = document.getElementById('main');
        const submitButton = profileForm ? profileForm.querySelector('button[type="submit"]') : null;

        if (imageInput && fileName) {
            imageInput.addEventListener('change', function () {
                fileName.textContent = this.files && this.files[0] ? this.files[0].name : 'No file selected';
            });
        }

        if (profileForm && submitButton) {
            profileForm.addEventListener('submit', function () {
                submitButton.disabled = true;
                submitButton.classList.add('is-loading');
            });
        }
    });
</script>
@endpush
