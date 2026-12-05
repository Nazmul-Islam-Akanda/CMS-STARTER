@extends('master')

@push('css')
    <style>
        .user-edit-page {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .user-edit-hero {
            align-items: center;
            background: linear-gradient(135deg, #ffffff 0%, #eef8f8 58%, #e8f6f7 100%);
            border: 1px solid #c5e5e7;
            border-radius: 16px;
            box-shadow: 0 18px 44px rgba(43, 137, 143, .10);
            display: flex;
            gap: 14px;
            justify-content: space-between;
            padding: 20px 22px;
        }

        .user-edit-eyebrow {
            color: #2b898f;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: .09em;
            text-transform: uppercase;
        }

        .user-edit-title {
            color: #17171f;
            font-size: 25px;
            font-weight: 900;
            margin: 3px 0 4px;
        }

        .user-edit-subtitle {
            color: #5f6470;
            font-size: 13px;
            margin: 0;
        }

        .user-edit-back {
            align-items: center;
            background: #fff;
            border: 1px solid #c8e3e5;
            border-radius: 999px;
            color: #1f6f74;
            display: inline-flex;
            flex-shrink: 0;
            font-size: 13px;
            font-weight: 900;
            gap: 7px;
            min-height: 40px;
            padding: 8px 14px;
            text-decoration: none;
            transition: .2s ease;
        }

        .user-edit-back:hover {
            background: #2b898f;
            border-color: #2b898f;
            color: #fff;
        }

        .user-edit-card {
            background: #fff;
            border: 1px solid #dcebed;
            border-radius: 16px;
            box-shadow: 0 16px 38px rgba(16, 24, 40, .06);
            overflow: hidden;
        }

        .user-edit-card-body {
            padding: 24px;
        }

        .user-edit-photo-panel {
            background: #f7fbfb;
            border: 1px solid #d2e9eb;
            border-radius: 14px;
            height: 100%;
            padding: 18px;
            text-align: center;
        }

        .user-edit-photo-heading {
            color: #1f6f74;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: .05em;
            margin-bottom: 14px;
            text-transform: uppercase;
        }

        .user-edit-photo-frame {
            background: #e8f6f7;
            border: 1px dashed #89c9ce;
            border-radius: 18px;
            margin: 0 auto;
            max-width: 220px;
            overflow: hidden;
            position: relative;
            width: 100%;
        }

        .user-edit-photo-frame::before {
            content: '';
            display: block;
            padding-top: 100%;
        }

        .user-edit-photo {
            height: 100%;
            inset: 0;
            object-fit: cover;
            position: absolute;
            width: 100%;
        }

        .user-edit-photo-remove {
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
            transition: .2s ease;
            width: 32px;
            z-index: 1;
        }

        .user-edit-photo-remove:hover {
            background: #dc3545;
            color: #fff;
        }

        .user-edit-upload-btn {
            font-family: inherit;
            border: 0;
            align-items: center;
            background: #111827;
            border-radius: 10px;
            color: #fff;
            cursor: pointer;
            display: inline-flex;
            font-size: 12px;
            font-weight: 900;
            gap: 7px;
            justify-content: center;
            margin-top: 13px;
            min-height: 40px;
            padding: 8px 14px;
            transition: .2s ease;
            width: 100%;
        }

        .user-edit-upload-btn:hover {
            background: #2b898f;
        }

        .user-edit-upload-hint {
            color: #7a828f;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.45;
            margin: 10px 0 0;
        }

        .user-edit-status {
            align-items: center;
            background: #dff1f2;
            border-radius: 999px;
            color: #007b5d;
            display: inline-flex;
            font-size: 11px;
            font-weight: 900;
            gap: 6px;
            margin-top: 12px;
            padding: 7px 10px;
        }

        .user-edit-status.is-frozen {
            background: #f1f5f9;
            color: #475569;
        }

        .user-edit-section-title {
            align-items: center;
            color: #1f6f74;
            display: flex;
            font-size: 12px;
            font-weight: 900;
            gap: 7px;
            letter-spacing: .05em;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .user-edit-divider {
            border-top: 1px dashed #d2e9eb;
            margin: 22px 0;
        }

        .user-edit-page .form-label {
            color: #3e424c;
            font-size: 13px;
            font-weight: 800;
        }

        .user-edit-page .form-control,
        .user-edit-page .form-select {
            border: 1px solid #c8e3e5;
            border-radius: 10px;
            min-height: 43px;
        }

        .user-edit-page .form-control:focus,
        .user-edit-page .form-select:focus {
            border-color: #2b898f;
            box-shadow: 0 0 0 .2rem rgba(43, 137, 143, .15);
        }

        .user-edit-help {
            color: #7a828f;
            font-size: 11px;
            font-weight: 700;
            margin-top: 6px;
        }

        .user-edit-password-wrap {
            position: relative;
        }

        .user-edit-password-wrap .form-control {
            padding-right: 46px;
        }

        .user-edit-password-toggle {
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
            transition: .2s ease;
            width: 36px;
            z-index: 2;
        }

        .user-edit-password-toggle:hover,
        .user-edit-password-toggle:focus {
            background: #e8f6f7;
            color: #2b898f;
            outline: 0;
        }

        .user-edit-footer {
            align-items: center;
            background: #fbfffd;
            border-top: 1px solid #dcebed;
            display: flex;
            gap: 9px;
            justify-content: flex-end;
            padding: 16px 24px;
        }

        .user-edit-cancel,
        .user-edit-save {
            border-radius: 10px;
            font-size: 13px;
            font-weight: 900;
            min-height: 42px;
            padding: 9px 18px;
        }

        .user-edit-cancel {
            background: #fff;
            border: 1px solid #c8e3e5;
            color: #475569;
            text-decoration: none;
        }

        .user-edit-cancel:hover {
            border-color: #2b898f;
            color: #1f6f74;
        }

        .user-edit-save {
            background: #2b898f;
            border: 0;
            box-shadow: 0 10px 24px rgba(43, 137, 143, .20);
            color: #fff;
        }

        .user-edit-save:hover {
            background: #237b80;
            color: #fff;
        }

        @media (max-width: 767.98px) {
            .user-edit-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 17px;
            }

            .user-edit-title {
                font-size: 22px;
            }

            .user-edit-card-body {
                padding: 16px;
            }

            .user-edit-footer {
                align-items: stretch;
                flex-direction: column-reverse;
                padding: 14px 16px;
            }

            .user-edit-cancel,
            .user-edit-save {
                text-align: center;
                width: 100%;
            }
        }
    </style>
@endpush

@section('contents')

    @php
        $userImage = $superAdmin->image ?: placeholderImage();
        $isActive = $superAdmin->status === 'active';
    @endphp

    <div class="user-edit-page">
        <section class="user-edit-hero">
            <div>
                <div class="user-edit-eyebrow">User Management</div>
                <h2 class="user-edit-title">Edit User</h2>
                <p class="user-edit-subtitle">Update account details, role access, password, and profile image.</p>
            </div>

            <a href="{{ route('users.list') }}" class="user-edit-back">
                <i class="fa-solid fa-arrow-left"></i>Back to Users
            </a>
        </section>

        <form action="{{ route('users.update', $superAdmin->id) }}" method="POST"
            class="user-edit-card">
            @csrf

            <div class="user-edit-card-body">
                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-3 col-md-4">
                        <div class="user-edit-photo-panel">
                            <div class="user-edit-photo-heading">Profile Photo</div>

                            <div class="user-edit-photo-frame">
                                <img id="imagePreview" src="{{ $userImage }}" alt="{{ $superAdmin->name }}"
                                    class="user-edit-photo">
                                <button type="button" id="removeImage" class="user-edit-photo-remove"
                                    title="Remove image" aria-label="Remove image">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>

                            <input type="hidden" id="userImageUrl" name="image" value="{{ old('image', $superAdmin->image) }}">
                            <button type="button" class="user-edit-upload-btn" data-media-picker="userImageUrl" data-media-accept="image">
                                <i class="fa-solid fa-photo-film"></i>Choose from Media
                            </button>

                            <p class="user-edit-upload-hint">Pick an image from the media library. A square image works best.</p>

                            <span class="user-edit-status {{ $isActive ? '' : 'is-frozen' }}">
                                <i class="fa-solid {{ $isActive ? 'fa-circle-check' : 'fa-circle-pause' }}"></i>
                                {{ ucfirst($superAdmin->status) }} Account
                            </span>

                            @error('image')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-9 col-md-8">
                        <div class="user-edit-section-title">
                            <i class="fa-regular fa-address-card"></i>Account Details
                        </div>

                        <div class="row g-3">
                            <div class="col-lg-6">
                                <label class="form-label">User Name <span class="text-danger">*</span></label>
                                <input required type="text" name="name" value="{{ old('name', $superAdmin->name) }}"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="Enter user name">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-lg-6">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input required type="email" name="email" value="{{ old('email', $superAdmin->email) }}"
                                    class="form-control @error('email') is-invalid @enderror" placeholder="Enter email address">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-lg-6">
                                <label class="form-label">Role <span class="text-danger">*</span></label>
                                <select required name="role_id" class="form-select @error('role_id') is-invalid @enderror">
                                    <option value="">Select Role</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}"
                                            {{ old('role_id', $superAdmin->role_id) == $role->id ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="user-edit-divider"></div>

                        <div class="user-edit-section-title">
                            <i class="fa-solid fa-key"></i>Change Password
                        </div>

                        <div class="row g-3">
                            <div class="col-lg-6">
                                <label for="editUserPassword" class="form-label">New Password</label>
                                <div class="user-edit-password-wrap">
                                    <input id="editUserPassword" type="password" name="password"
                                        class="form-control @error('password')  @enderror"
                                        placeholder="Leave blank to keep existing password" autocomplete="new-password">
                                    <button type="button" class="user-edit-password-toggle"
                                        data-password-toggle="editUserPassword" aria-label="Show new password"
                                        aria-pressed="false">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <div class="user-edit-help">Use at least 6 characters.</div>
                            </div>

                            <div class="col-lg-6">
                                <label for="editUserPasswordConfirmation" class="form-label">Confirm New Password</label>
                                <div class="user-edit-password-wrap">
                                    <input id="editUserPasswordConfirmation" type="password"
                                        name="password_confirmation" class="form-control"
                                        placeholder="Repeat the new password" autocomplete="new-password">
                                    <button type="button" class="user-edit-password-toggle"
                                        data-password-toggle="editUserPasswordConfirmation"
                                        aria-label="Show password confirmation" aria-pressed="false">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                                <div class="user-edit-help">Required only when changing the password.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @hasPermission('users.update')
                <div class="user-edit-footer">
                    <a href="{{ route('users.list') }}" class="user-edit-cancel">Cancel</a>
                    <button type="submit" class="user-edit-save">
                        <i class="fa-solid fa-floppy-disk me-1"></i>Save Changes
                    </button>
                </div>
            @endHasPermission
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const imageUrl = document.getElementById('userImageUrl');
            const imagePreview = document.getElementById('imagePreview');
            const removeImage = document.getElementById('removeImage');
            const placeholder = @json(placeholderImage());

            // The image is chosen from the media library; the hidden input holds its URL.
            function showImage(url) {
                imagePreview.src = url || placeholder;
                removeImage.style.display = url ? '' : 'none';
            }

            imageUrl.addEventListener('change', () => showImage(imageUrl.value));

            removeImage.addEventListener('click', function() {
                imageUrl.value = '';
                showImage('');
            });

            showImage(imageUrl.value);

            document.querySelectorAll('[data-password-toggle]').forEach(function(button) {
                button.addEventListener('click', function() {
                    const input = document.getElementById(button.dataset.passwordToggle);
                    const isVisible = input.type === 'text';

                    input.type = isVisible ? 'password' : 'text';
                    button.setAttribute('aria-pressed', isVisible ? 'false' : 'true');
                    button.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');
                    button.querySelector('i').className = isVisible
                        ? 'fa-regular fa-eye'
                        : 'fa-regular fa-eye-slash';
                });
            });
        });
    </script>

@endsection
