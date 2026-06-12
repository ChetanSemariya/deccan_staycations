@extends('admin.layouts.master')

@push('styles')
<style>
    .password-page {
        min-height: calc(100vh - 57px);
        background:
            radial-gradient(circle at top left, rgba(0, 121, 245, 0.14), transparent 32%),
            linear-gradient(180deg, #f4f8ff 0%, #eef3fb 100%);
    }

    .password-page .content-header {
        padding: 28px 0 10px;
    }

    .password-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    .password-hero__title {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .password-hero__icon {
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

    .password-hero__title h1 {
        margin: 0;
        color: #26344f;
        font-size: 2rem;
        font-weight: 800;
    }

    .password-hero__title p {
        margin: 6px 0 0;
        color: #6c7d9b;
        font-size: 1rem;
    }

    .password-breadcrumb {
        margin: 0;
        padding: 12px 18px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.72);
        backdrop-filter: blur(10px);
        box-shadow: 0 14px 30px rgba(48, 73, 120, 0.08);
    }

    .password-breadcrumb .breadcrumb-item,
    .password-breadcrumb .breadcrumb-item a {
        font-size: 0.98rem;
        font-weight: 600;
        color: #53637f;
    }

    .password-breadcrumb .breadcrumb-item.active {
        color: #26344f;
    }

    .password-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
        color: #94a3bd;
    }

    .password-shell {
        overflow: hidden;
        border: 1px solid rgba(215, 227, 247, 0.9);
        border-radius: 32px;
        background: rgba(255, 255, 255, 0.92);
        box-shadow: 0 24px 55px rgba(57, 75, 111, 0.12);
    }

    .password-alert {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 18px;
        padding: 16px 20px;
        border: 0;
        border-radius: 18px;
        box-shadow: 0 10px 24px rgba(29, 43, 73, 0.08);
    }

    .password-alert__icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .password-alert strong {
        display: block;
        margin-bottom: 2px;
        font-size: 0.95rem;
    }

    .password-alert p {
        margin: 0;
        font-size: 0.95rem;
    }

    .password-alert.alert-success {
        background: linear-gradient(135deg, rgba(61, 191, 120, 0.12), rgba(255, 255, 255, 0.94));
        color: #1d6a43;
    }

    .password-alert.alert-success .password-alert__icon {
        background: rgba(61, 191, 120, 0.18);
        color: #1d6a43;
    }

    .password-alert.alert-danger {
        background: linear-gradient(135deg, rgba(235, 87, 87, 0.12), rgba(255, 255, 255, 0.94));
        color: #a13838;
    }

    .password-alert.alert-danger .password-alert__icon {
        background: rgba(235, 87, 87, 0.16);
        color: #a13838;
    }

    .password-alert .close {
        margin-left: auto;
        padding: 0;
        color: inherit;
        opacity: 0.75;
    }

    .password-shell__header {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 38px 40px 30px;
        border-bottom: 1px solid #edf2fb;
        background: linear-gradient(135deg, rgba(79, 142, 247, 0.06), rgba(255, 255, 255, 0.96));
    }

    .password-shell__header-icon {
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

    .password-shell__header h2 {
        margin: 0;
        color: #1f2f4b;
        font-size: 2rem;
        font-weight: 800;
    }

    .password-shell__header p {
        margin: 8px 0 0;
        color: #6780a7;
        font-size: 1.05rem;
    }

    .password-form__panel {
        height: 100%;
        padding: 36px 40px 30px;
    }

    .password-form__panel--inputs {
        border-right: 1px solid #edf2fb;
    }

    .password-field {
        margin-bottom: 28px;
    }

    .password-label {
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

    .password-label i {
        color: #4f8ef7;
        font-size: 0.95rem;
    }

    .password-label span {
        color: #eb5757;
    }

    .password-input-wrap {
        position: relative;
    }

    .password-input {
        height: 60px;
        border: 1px solid #d7e3f7;
        border-radius: 22px;
        padding: 16px 56px 16px 20px;
        color: #20304b;
        font-size: 1.02rem;
        font-weight: 600;
        background: #fff;
        box-shadow: none;
        transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
    }

    .password-input:focus {
        border-color: #4f8ef7;
        box-shadow: 0 0 0 4px rgba(79, 142, 247, 0.12);
        transform: translateY(-1px);
    }

    .password-toggle {
        position: absolute;
        top: 50%;
        right: 18px;
        transform: translateY(-50%);
        width: 38px;
        height: 38px;
        border: 0;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eef4ff;
        color: #5f79a4;
        box-shadow: none !important;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .password-toggle:hover {
        background: #dfeafe;
        color: #2f6dde;
    }

    .password-toggle:focus {
        color: #2f6dde;
    }

    .password-status {
        min-height: 22px;
        margin-top: 12px;
        font-size: 0.93rem;
        font-weight: 700;
    }

    #vefiryCurrentPwd.is-valid {
        color: #1d8a54;
    }

    #vefiryCurrentPwd.is-invalid {
        color: #d64545;
    }

    .password-match-status {
        display: none;
        align-items: center;
        gap: 8px;
        margin-top: 12px;
        font-size: 0.93rem;
        font-weight: 700;
    }

    .password-match-status.is-visible {
        display: inline-flex;
    }

    .password-match-status.is-valid {
        color: #1d8a54;
    }

    .password-match-status.is-invalid {
        color: #d64545;
    }

    .password-note {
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

    .password-note i {
        color: #6e86ab;
    }

    .password-security {
        height: 100%;
        padding: 8px;
        border: 1px dashed #d6e2f7;
        border-radius: 28px;
        background:
            radial-gradient(circle at top, rgba(79, 142, 247, 0.12), transparent 40%),
            linear-gradient(180deg, #fbfdff 0%, #f4f8ff 100%);
    }

    .password-security__inner {
        min-height: 420px;
        height: 100%;
        border-radius: 24px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 30px;
    }

    .password-security__badge {
        width: 112px;
        height: 112px;
        border-radius: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 24px;
        background: linear-gradient(135deg, #4f8ef7 0%, #2f6dde 100%);
        color: #fff;
        font-size: 2.2rem;
        box-shadow: 0 26px 40px rgba(47, 109, 222, 0.18);
    }

    .password-security__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        width: fit-content;
        margin-bottom: 14px;
        padding: 12px 18px;
        border-radius: 999px;
        background: #edf3ff;
        color: #5f79a4;
        font-size: 0.94rem;
        font-weight: 700;
    }

    .password-security__title {
        margin: 0 0 10px;
        color: #26344f;
        font-size: 1.65rem;
        font-weight: 800;
    }

    .password-security__subtitle {
        margin: 0 0 24px;
        color: #6e82a9;
        font-size: 0.98rem;
        font-weight: 600;
        line-height: 1.7;
    }

    .password-security__account {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 24px;
        padding: 18px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.78);
        box-shadow: 0 16px 24px rgba(52, 76, 118, 0.08);
    }

    .password-security__account-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #edf3ff;
        color: #2f6dde;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .password-security__account strong {
        display: block;
        color: #26344f;
        font-size: 1rem;
        font-weight: 800;
    }

    .password-security__account span {
        color: #6e82a9;
        font-size: 0.93rem;
        font-weight: 600;
    }

    .password-rules {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .password-rules li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 0;
        color: #556987;
        font-size: 0.97rem;
        font-weight: 600;
        border-bottom: 1px solid rgba(214, 226, 247, 0.7);
    }

    .password-rules li:last-child {
        border-bottom: 0;
    }

    .password-rules i {
        margin-top: 3px;
        color: #4f8ef7;
    }

    .password-shell__footer {
        display: flex;
        justify-content: flex-end;
        padding: 20px 40px 34px;
        border-top: 1px solid #edf2fb;
        background: rgba(255, 255, 255, 0.95);
    }

    .password-submit {
        min-width: 240px;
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
        font-size: 1.08rem;
        font-weight: 700;
        box-shadow: 0 18px 35px rgba(36, 51, 71, 0.2);
        transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
    }

    .password-submit:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 24px 35px rgba(36, 51, 71, 0.26);
    }

    .password-submit:focus {
        color: #fff;
        box-shadow: 0 0 0 4px rgba(46, 64, 90, 0.16);
    }

    .password-submit:disabled,
    .password-submit.is-loading {
        opacity: 0.85;
        cursor: not-allowed;
        transform: none;
    }

    @media (max-width: 991.98px) {
        .password-hero {
            flex-direction: column;
            align-items: flex-start;
        }

        .password-form__panel--inputs {
            border-right: 0;
            border-bottom: 1px solid #edf2fb;
        }

        .password-shell__header,
        .password-form__panel,
        .password-shell__footer {
            padding-left: 24px;
            padding-right: 24px;
        }

        .password-security__inner {
            min-height: 360px;
        }
    }

    @media (max-width: 767.98px) {
        .password-page .content-header {
            padding-top: 18px;
        }

        .password-hero__title {
            align-items: flex-start;
        }

        .password-hero__title h1,
        .password-shell__header h2 {
            font-size: 1.6rem;
        }

        .password-shell {
            border-radius: 24px;
        }

        .password-shell__header {
            align-items: flex-start;
        }

        .password-shell__footer {
            justify-content: stretch;
        }

        .password-submit {
            width: 100%;
            min-width: 0;
        }
    }
</style>
@endpush

@section('content')
@php
    $adminUser = Auth::guard('admin')->user();
@endphp

<div class="content-wrapper password-page">
    <section class="content-header">
        <div class="container-fluid">
            <div class="password-hero">
                <div class="password-hero__title">
                    <span class="password-hero__icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </span>
                    <div>
                        <h1>Security Settings</h1>
                        <p>Refresh your administrator password with a stronger, safer set of credentials.</p>
                    </div>
                </div>

                <ol class="breadcrumb float-sm-right password-breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa-solid fa-house mr-1"></i>{{ trans('messages.home') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="javascript:;">{{ trans('messages.setting') }}</a></li>
                    <li class="breadcrumb-item active">{{ trans('messages.change password') }}</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="content pb-4">
        <div class="container-fluid">
            @if(Session::has('success_message'))
                <div class="alert alert-success alert-dismissible fade show password-alert" role="alert">
                    <span class="password-alert__icon">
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
                <div class="alert alert-danger alert-dismissible fade show password-alert" role="alert">
                    <span class="password-alert__icon">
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

            <div class="password-shell">
                <div class="password-shell__header">
                    <span class="password-shell__header-icon">
                        <i class="fa-solid fa-key"></i>
                    </span>
                    <div>
                        <h2>Update your password</h2>
                        <p>Confirm your current password, then choose a secure replacement for your account.</p>
                    </div>
                </div>

                <form action="{{ url('admin/change-password') }}" method="post" id="changePasswordForm" enctype="multipart/form-data">
                    @csrf

                    <div class="row no-gutters">
                        <div class="col-lg-6">
                            <div class="password-form__panel password-form__panel--inputs">
                                <div class="form-group password-field">
                                    <label class="password-label" for="current_pwd">
                                        <i class="fa-solid fa-lock"></i>
                                        {{ trans('messages.old password') }} <span>*</span>
                                    </label>
                                    <div class="password-input-wrap">
                                        <input type="password" class="form-control password-input" id="current_pwd" name="current_pwd" required autocomplete="current-password" placeholder="{{ trans('messages.Enter old password') }}">
                                        <button type="button" class="password-toggle" data-toggle-password="#current_pwd" aria-label="Show current password">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="password-status">
                                        <span id="vefiryCurrentPwd"></span>
                                    </div>
                                </div>

                                <div class="form-group password-field">
                                    <label class="password-label" for="new_pwd">
                                        <i class="fa-solid fa-key"></i>
                                        {{ trans('messages.new password') }} <span>*</span>
                                    </label>
                                    <div class="password-input-wrap">
                                        <input type="password" class="form-control password-input" id="new_pwd" name="new_pwd" required autocomplete="new-password" placeholder="{{ trans('messages.Enter new password') }}">
                                        <button type="button" class="password-toggle" data-toggle-password="#new_pwd" aria-label="Show new password">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="form-group password-field">
                                    <label class="password-label" for="confirm_pwd">
                                        <i class="fa-solid fa-circle-check"></i>
                                        {{ trans('messages.confirm password') }} <span>*</span>
                                    </label>
                                    <div class="password-input-wrap">
                                        <input type="password" class="form-control password-input" id="confirm_pwd" name="confirm_pwd" required autocomplete="new-password" placeholder="{{ trans('messages.Enter confirm password') }}">
                                        <button type="button" class="password-toggle" data-toggle-password="#confirm_pwd" aria-label="Show confirm password">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    </div>
                                    <div id="passwordMatchStatus" class="password-match-status">
                                        <i class="fa-solid fa-circle-info"></i>
                                        <span></span>
                                    </div>
                                </div>

                                <div class="password-note">
                                    <i class="fa-solid fa-circle-info"></i>
                                    <span>Choose a password that is hard to guess and avoid reusing your old password.</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="password-form__panel">
                                <div class="password-security">
                                    <div class="password-security__inner">
                                        <span class="password-security__badge">
                                            <i class="fa-solid fa-user-shield"></i>
                                        </span>

                                        <span class="password-security__eyebrow">
                                            <i class="fa-solid fa-rotate"></i>
                                            Secure your administrator access
                                        </span>

                                        <h3 class="password-security__title">Keep this account protected</h3>
                                        <p class="password-security__subtitle">A strong password improves account security and helps protect sensitive admin actions across the dashboard.</p>

                                        <div class="password-security__account">
                                            <span class="password-security__account-icon">
                                                <i class="fa-solid fa-user"></i>
                                            </span>
                                            <div>
                                                <strong>{{ $adminUser->name ?? 'Administrator' }}</strong>
                                                <span>{{ $adminUser->email ?? 'Admin account' }}</span>
                                            </div>
                                        </div>

                                        <ul class="password-rules">
                                            <li>
                                                <i class="fa-solid fa-check"></i>
                                                <span>Use at least 8 characters with a mix of letters, numbers, and symbols if possible.</span>
                                            </li>
                                            <li>
                                                <i class="fa-solid fa-check"></i>
                                                <span>Make sure the new password is different from your current one.</span>
                                            </li>
                                            <li>
                                                <i class="fa-solid fa-check"></i>
                                                <span>Store the updated password securely so you can access the admin panel later.</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="password-shell__footer">
                        <button type="submit" class="btn password-submit">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>{{ trans('messages.update password') }}</span>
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
    document.addEventListener('DOMContentLoaded', function () {
        const currentPasswordStatus = document.getElementById('vefiryCurrentPwd');
        const newPasswordInput = document.getElementById('new_pwd');
        const confirmPasswordInput = document.getElementById('confirm_pwd');
        const matchStatus = document.getElementById('passwordMatchStatus');
        const passwordForm = document.getElementById('changePasswordForm');
        const submitButton = passwordForm ? passwordForm.querySelector('button[type="submit"]') : null;

        document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.querySelector(this.getAttribute('data-toggle-password'));
                const icon = this.querySelector('i');

                if (!input || !icon) {
                    return;
                }

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                icon.classList.toggle('fa-eye', !isPassword);
                icon.classList.toggle('fa-eye-slash', isPassword);
            });
        });

        if (currentPasswordStatus) {
            const syncCurrentPasswordState = function () {
                const statusText = currentPasswordStatus.textContent.trim().toLowerCase();
                currentPasswordStatus.classList.remove('is-valid', 'is-invalid');

                if (statusText.indexOf('incorrect') !== -1 || statusText.indexOf('false') !== -1) {
                    currentPasswordStatus.classList.add('is-invalid');
                } else if (statusText.indexOf('correct') !== -1 || statusText.indexOf('true') !== -1) {
                    currentPasswordStatus.classList.add('is-valid');
                }
            };

            new MutationObserver(syncCurrentPasswordState).observe(currentPasswordStatus, {
                childList: true,
                characterData: true,
                subtree: true
            });

            syncCurrentPasswordState();
        }

        const syncPasswordMatchState = function () {
            if (!newPasswordInput || !confirmPasswordInput || !matchStatus) {
                return;
            }

            const newPassword = newPasswordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            const statusLabel = matchStatus.querySelector('span');

            matchStatus.classList.remove('is-valid', 'is-invalid', 'is-visible');

            if (!confirmPassword.length) {
                if (statusLabel) {
                    statusLabel.textContent = '';
                }
                return;
            }

            matchStatus.classList.add('is-visible');

            if (newPassword === confirmPassword) {
                matchStatus.classList.add('is-valid');
                if (statusLabel) {
                    statusLabel.textContent = 'Passwords match';
                }
            } else {
                matchStatus.classList.add('is-invalid');
                if (statusLabel) {
                    statusLabel.textContent = 'Passwords do not match';
                }
            }
        };

        if (newPasswordInput && confirmPasswordInput) {
            newPasswordInput.addEventListener('input', syncPasswordMatchState);
            confirmPasswordInput.addEventListener('input', syncPasswordMatchState);
        }

        if (passwordForm && submitButton) {
            passwordForm.addEventListener('submit', function () {
                submitButton.disabled = true;
                submitButton.classList.add('is-loading');
            });
        }
    });
</script>
@endpush
