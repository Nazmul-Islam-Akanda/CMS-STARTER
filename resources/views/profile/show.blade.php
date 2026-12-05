@extends('master')

@push('css')
<style>
    .personal-profile-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .personal-profile-hero {
        align-items: center;
        background:
            radial-gradient(circle at 90% 10%, rgba(0, 185, 133, .18), transparent 28%),
            linear-gradient(135deg, #fff 0%, #f0fdf8 58%, #e7fff5 100%);
        border: 1px solid #c5e5e7;
        border-radius: 18px;
        box-shadow: 0 18px 44px rgba(43, 137, 143, .09);
        display: flex;
        gap: 18px;
        padding: 24px;
    }

    .personal-profile-avatar,
    .personal-profile-avatar-placeholder {
        border: 5px solid #fff;
        border-radius: 18px;
        box-shadow: 0 12px 30px rgba(16, 24, 40, .13);
        flex-shrink: 0;
        height: 108px;
        width: 108px;
    }

    .personal-profile-avatar {
        object-fit: cover;
    }

    .personal-profile-avatar-placeholder {
        align-items: center;
        background: #dff1f2;
        color: #2b898f;
        display: flex;
        font-size: 38px;
        justify-content: center;
    }

    .personal-profile-eyebrow {
        color: #2b898f;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: .1em;
        text-transform: uppercase;
    }

    .personal-profile-name {
        color: #17171f;
        font-size: 27px;
        font-weight: 900;
        margin: 4px 0 5px;
    }

    .personal-profile-email {
        color: #68756f;
        font-size: 13px;
        margin: 0;
    }

    .personal-profile-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 13px;
    }

    .personal-profile-pill {
        align-items: center;
        background: #dff1f2;
        border-radius: 999px;
        color: #007b5d;
        display: inline-flex;
        font-size: 11px;
        font-weight: 900;
        gap: 6px;
        padding: 7px 10px;
    }

    .personal-profile-pill.role {
        background: #111827;
        color: #fff;
    }

    .personal-profile-grid {
        display: grid;
        gap: 20px;
        grid-template-columns: minmax(0, 1.35fr) minmax(320px, .65fr);
    }

    .personal-profile-card {
        background: #fff;
        border: 1px solid #dcebed;
        border-radius: 17px;
        box-shadow: 0 14px 34px rgba(16, 24, 40, .06);
        overflow: hidden;
    }

    .personal-profile-card-header {
        align-items: center;
        background: #effdf8;
        border-bottom: 1px solid #d2e9eb;
        display: flex;
        gap: 11px;
        padding: 17px 20px;
    }

    .personal-profile-card-icon {
        align-items: center;
        background: #d9f7ec;
        border-radius: 10px;
        color: #2b898f;
        display: flex;
        height: 36px;
        justify-content: center;
        width: 36px;
    }

    .personal-profile-card-title {
        color: #173a30;
        font-size: 15px;
        font-weight: 900;
        margin: 0;
    }

    .personal-profile-card-subtitle {
        color: #75827c;
        font-size: 11px;
        margin: 2px 0 0;
    }

    .personal-profile-card-body {
        padding: 20px;
    }

    .personal-profile-form-grid {
        display: grid;
        gap: 17px;
        grid-template-columns: 180px minmax(0, 1fr);
    }

    .personal-profile-photo-frame {
        aspect-ratio: 1;
        background: linear-gradient(145deg, #f6fffb, #e8faf3);
        border: 1px dashed #9edfc8;
        border-radius: 15px;
        overflow: hidden;
        position: relative;
    }

    .personal-profile-photo,
    .personal-profile-photo-placeholder {
        height: 100%;
        inset: 0;
        position: absolute;
        width: 100%;
    }

    .personal-profile-photo {
        object-fit: cover;
    }

    .personal-profile-photo-placeholder {
        align-items: center;
        color: #2b898f;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .personal-profile-photo-placeholder i {
        font-size: 42px;
        margin-bottom: 8px;
    }

    .personal-profile-photo-placeholder span {
        color: #687c74;
        font-size: 11px;
        font-weight: 800;
    }

    .personal-profile-photo-remove {
        align-items: center;
        background: rgba(255, 255, 255, .94);
        border: 1px solid #ffd1d1;
        border-radius: 999px;
        color: #b42318;
        display: flex;
        height: 32px;
        justify-content: center;
        position: absolute;
        right: 9px;
        top: 9px;
        width: 32px;
        z-index: 2;
    }

    .personal-profile-upload {
        align-items: center;
        background: #111827;
        border-radius: 10px;
        color: #fff;
        cursor: pointer;
        display: flex;
        font-size: 12px;
        font-weight: 900;
        gap: 7px;
        justify-content: center;
        margin-top: 10px;
        min-height: 40px;
        padding: 8px 10px;
        transition: .2s ease;
    }

    .personal-profile-upload:hover {
        background: #2b898f;
    }

    .personal-profile-fields {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .personal-profile-page .form-label {
        color: #3e4a45;
        font-size: 12px;
        font-weight: 900;
    }

    .personal-profile-page .form-control {
        border: 1px solid #c8e3e5;
        border-radius: 10px;
        min-height: 44px;
    }

    .personal-profile-page .form-control:focus {
        border-color: #2b898f;
        box-shadow: 0 0 0 .2rem rgba(43, 137, 143, .13);
    }

    .personal-profile-help {
        color: #7a8781;
        font-size: 10px;
        line-height: 1.5;
        margin: 7px 0 0;
    }

    .personal-profile-submit {
        align-items: center;
        background: #2b898f;
        border: 0;
        border-radius: 10px;
        box-shadow: 0 9px 20px rgba(43, 137, 143, .2);
        color: #fff;
        display: inline-flex;
        font-size: 12px;
        font-weight: 900;
        gap: 7px;
        justify-content: center;
        min-height: 42px;
        padding: 9px 16px;
        transition: .2s ease;
    }

    .personal-profile-submit:hover {
        background: #237b80;
    }

    .personal-password-wrap {
        position: relative;
    }

    .personal-password-wrap .form-control {
        padding-right: 45px;
    }

    .personal-password-toggle {
        align-items: center;
        background: transparent;
        border: 0;
        border-radius: 8px;
        color: #708078;
        display: flex;
        height: 34px;
        justify-content: center;
        position: absolute;
        right: 5px;
        top: 5px;
        width: 35px;
    }

    .personal-password-toggle:hover,
    .personal-password-toggle:focus {
        background: #e8f6f7;
        color: #2b898f;
        outline: 0;
    }

    @media (max-width: 991.98px) {
        .personal-profile-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575.98px) {
        .personal-profile-hero {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px;
        }

        .personal-profile-avatar,
        .personal-profile-avatar-placeholder {
            height: 88px;
            width: 88px;
        }

        .personal-profile-name {
            font-size: 22px;
        }

        .personal-profile-card-body {
            padding: 16px;
        }

        .personal-profile-form-grid {
            grid-template-columns: 1fr;
        }

        .personal-profile-photo-column {
            margin: 0 auto;
            max-width: 220px;
            width: 100%;
        }

        .personal-profile-submit {
            width: 100%;
        }
    }
</style>
@endpush

@section('contents')
@php
    $roleName = optional($user->roles)->name ?? 'No role assigned';
    $isActive = $user->status === 'active';
@endphp

<div class="personal-profile-page">
    <section class="personal-profile-hero">
        @if($user->image)
            <img src="{{ $user->image }}" alt="{{ $user->name }}" class="personal-profile-avatar" data-image-fallback>
            <span class="personal-profile-avatar-placeholder d-none" data-image-placeholder>
                <i class="fa-solid fa-user"></i>
            </span>
        @else
            <span class="personal-profile-avatar-placeholder">
                <i class="fa-solid fa-user"></i>
            </span>
        @endif

        <div>
            <span class="personal-profile-eyebrow">My account</span>
            <h2 class="personal-profile-name">{{ $user->name }}</h2>
            <p class="personal-profile-email"><i class="fa-regular fa-envelope me-1"></i>{{ $user->email }}</p>
            <div class="personal-profile-meta">
                <span class="personal-profile-pill role"><i class="fa-solid fa-user-shield"></i>{{ $roleName }}</span>
                <span class="personal-profile-pill">
                    <i class="fa-solid {{ $isActive ? 'fa-circle-check' : 'fa-circle-pause' }}"></i>
                    {{ ucfirst($user->status) }}
                </span>
            </div>
        </div>
    </section>

    <div class="personal-profile-grid">
        <section class="personal-profile-card">
            <div class="personal-profile-card-header">
                <span class="personal-profile-card-icon"><i class="fa-regular fa-address-card"></i></span>
                <div>
                    <h3 class="personal-profile-card-title">Personal information</h3>
                    <p class="personal-profile-card-subtitle">Update your name, email address and profile photo.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}"
                class="personal-profile-card-body">
                @csrf
                @method('PUT')
                <input type="hidden" name="remove_image" id="removeProfileImageValue" value="0">

                <div class="personal-profile-form-grid">
                    <div class="personal-profile-photo-column">
                        <div class="personal-profile-photo-frame">
                            <div id="profilePhotoPlaceholder" class="personal-profile-photo-placeholder {{ $user->image ? 'd-none' : '' }}">
                                <i class="fa-solid fa-user"></i>
                                <span>No profile image</span>
                            </div>
                            <img id="profilePhotoPreview" src="{{ $user->image ?: '' }}" alt="Profile photo preview"
                                class="personal-profile-photo {{ $user->image ? '' : 'd-none' }}">
                            <button type="button" id="removeProfileImage"
                                class="personal-profile-photo-remove {{ $user->image ? '' : 'd-none' }}"
                                aria-label="Remove profile image">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                        <input type="hidden" name="image_url" id="profileImageUrl" value="{{ old('image_url') }}">
                        <button type="button" class="personal-profile-upload" data-media-picker="profileImageUrl" data-media-accept="image">
                            <i class="fa-solid fa-photo-film"></i>Choose from media
                        </button>
                        <p class="personal-profile-help">Pick an image from the media library, or upload one there.</p>
                        @error('image_url')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="personal-profile-fields">
                        <div>
                            <label for="profileName" class="form-label">Full name <span class="text-danger">*</span></label>
                            <input id="profileName" type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}" required autocomplete="name">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label for="profileEmail" class="form-label">Email address <span class="text-danger">*</span></label>
                            <input id="profileEmail" type="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}" required autocomplete="email">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mt-auto pt-1">
                            <button type="submit" class="personal-profile-submit">
                                <i class="fa-solid fa-floppy-disk"></i>Save profile
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <section class="personal-profile-card">
            <div class="personal-profile-card-header">
                <span class="personal-profile-card-icon"><i class="fa-solid fa-shield-halved"></i></span>
                <div>
                    <h3 class="personal-profile-card-title">Change password</h3>
                    <p class="personal-profile-card-subtitle">Use a unique password with at least 8 characters.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.password.update') }}" class="personal-profile-card-body">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="currentPassword" class="form-label">Current password <span class="text-danger">*</span></label>
                    <div class="personal-password-wrap">
                        <input id="currentPassword" type="password" name="current_password"
                            class="form-control {{ $errors->passwordUpdate->has('current_password') ? 'is-invalid' : '' }}"
                            required autocomplete="current-password">
                        <button type="button" class="personal-password-toggle" data-password-toggle="currentPassword"
                            aria-label="Show current password" aria-pressed="false">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @if($errors->passwordUpdate->has('current_password'))
                        <div class="text-danger small mt-1">{{ $errors->passwordUpdate->first('current_password') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="newPassword" class="form-label">New password <span class="text-danger">*</span></label>
                    <div class="personal-password-wrap">
                        <input id="newPassword" type="password" name="password"
                            class="form-control {{ $errors->passwordUpdate->has('password') ? 'is-invalid' : '' }}"
                            required autocomplete="new-password">
                        <button type="button" class="personal-password-toggle" data-password-toggle="newPassword"
                            aria-label="Show new password" aria-pressed="false">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @if($errors->passwordUpdate->has('password'))
                        <div class="text-danger small mt-1">{{ $errors->passwordUpdate->first('password') }}</div>
                    @endif
                </div>

                <div class="mb-4">
                    <label for="newPasswordConfirmation" class="form-label">Confirm new password <span class="text-danger">*</span></label>
                    <div class="personal-password-wrap">
                        <input id="newPasswordConfirmation" type="password" name="password_confirmation"
                            class="form-control" required autocomplete="new-password">
                        <button type="button" class="personal-password-toggle" data-password-toggle="newPasswordConfirmation"
                            aria-label="Show password confirmation" aria-pressed="false">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="personal-profile-submit">
                    <i class="fa-solid fa-key"></i>Change password
                </button>
            </form>
        </section>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const preview = document.getElementById('profilePhotoPreview');
        const placeholder = document.getElementById('profilePhotoPlaceholder');
        const removeButton = document.getElementById('removeProfileImage');
        const removeValue = document.getElementById('removeProfileImageValue');

        function showPlaceholder() {
            preview.removeAttribute('src');
            preview.classList.add('d-none');
            placeholder.classList.remove('d-none');
            removeButton.classList.add('d-none');
        }

        preview.addEventListener('error', showPlaceholder);

        removeButton.addEventListener('click', function() {
            document.getElementById('profileImageUrl').value = '';
            removeValue.value = '1';
            showPlaceholder();
        });

        document.querySelectorAll('[data-image-fallback]').forEach(function(image) {
            const showFallback = function() {
                image.classList.add('d-none');
                image.nextElementSibling?.classList.remove('d-none');
            };

            image.addEventListener('error', showFallback);

            if (image.complete && image.naturalWidth === 0) {
                showFallback();
            }
        });

        document.querySelectorAll('[data-password-toggle]').forEach(function(button) {
            button.addEventListener('click', function() {
                const passwordInput = document.getElementById(button.dataset.passwordToggle);
                const isVisible = passwordInput.type === 'text';

                passwordInput.type = isVisible ? 'password' : 'text';
                button.setAttribute('aria-pressed', isVisible ? 'false' : 'true');
                button.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');
                button.querySelector('i').className = isVisible ? 'fa-regular fa-eye' : 'fa-regular fa-eye-slash';
            });
        });

        const profileImageUrl = document.getElementById('profileImageUrl');
        // The image is chosen from the media library; the hidden input holds its URL.
        profileImageUrl.addEventListener('change', function () {
            if (!this.value) return;
            preview.src = this.value;
            preview.classList.remove('d-none');
            placeholder.classList.add('d-none');
            removeButton.classList.remove('d-none');
            removeValue.value = '0';
        });
        if (profileImageUrl.value) profileImageUrl.dispatchEvent(new Event('change'));
    });
</script>
@endsection
