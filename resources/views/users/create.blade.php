@extends('master')

@push('css')
<style>
    .user-create-shell {
        margin: 0 auto;
        max-width: 1120px;
    }

    .user-create-card {
        background: #fff;
        border: 1px solid #dcebed;
        border-radius: 20px;
        box-shadow: 0 18px 48px rgba(24, 95, 101, .08);
        overflow: hidden;
    }

    .user-create-header {
        align-items: center;
        background:
            radial-gradient(circle at 94% 20%, rgba(25, 175, 208, .14), transparent 25%),
            linear-gradient(120deg, #f7fbfb 0%, #e8f6f7 100%);
        border-bottom: 1px solid #c8e3e5;
        display: flex;
        justify-content: space-between;
        padding: 22px 24px;
    }

    .user-create-title-wrap {
        align-items: center;
        display: flex;
        gap: 13px;
        min-width: 0;
    }

    .user-create-title-icon {
        align-items: center;
        background: #2b898f;
        border-radius: 12px;
        box-shadow: 0 8px 18px rgba(43, 137, 143, .2);
        color: #fff;
        display: flex;
        flex: 0 0 auto;
        height: 44px;
        justify-content: center;
        width: 44px;
    }

    .user-create-title {
        color: #17383b;
        font-size: 20px;
        font-weight: 800;
        line-height: 1.25;
        margin: 0;
    }

    .user-create-subtitle {
        color: #708789;
        font-size: 12px;
        line-height: 1.5;
        margin: 3px 0 0;
    }

    .user-create-back {
        align-items: center;
        background: #fff;
        border: 1px solid #bddadc;
        border-radius: 10px;
        color: #1f6f74;
        display: inline-flex;
        flex: 0 0 auto;
        font-size: 12px;
        font-weight: 700;
        gap: 7px;
        min-height: 40px;
        padding: 8px 13px;
        text-decoration: none;
        transition: .2s ease;
    }

    .user-create-back:hover {
        background: #2b898f;
        border-color: #2b898f;
        color: #fff;
    }

    .user-create-body {
        display: grid;
        gap: 28px;
        grid-template-columns: 280px minmax(0, 1fr);
        padding: 28px;
    }

    .user-photo-panel {
        background: #f7fbfb;
        border: 1px solid #d6e9eb;
        border-radius: 16px;
        padding: 16px;
    }

    .user-photo-label {
        color: #38585b;
        display: block;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 11px;
    }

    .user-image-frame {
        aspect-ratio: 1 / 1;
        background: linear-gradient(145deg, #f9fdfd, #e6f4f5);
        border: 1px dashed #89c9ce;
        border-radius: 14px;
        overflow: hidden;
        position: relative;
        width: 100%;
    }

    .user-image-placeholder {
        align-items: center;
        color: #6b8183;
        display: flex;
        flex-direction: column;
        height: 100%;
        justify-content: center;
        padding: 22px;
        text-align: center;
        width: 100%;
    }

    .user-image-placeholder-icon {
        align-items: center;
        background: #dff1f2;
        border: 1px solid #b8dde0;
        border-radius: 50%;
        color: #2b898f;
        display: flex;
        font-size: 27px;
        height: 68px;
        justify-content: center;
        margin-bottom: 12px;
        width: 68px;
    }

    .user-image-placeholder strong {
        color: #36585b;
        font-size: 13px;
        line-height: 1.35;
    }

    .user-image-placeholder span {
        font-size: 11px;
        line-height: 1.45;
        margin-top: 5px;
    }

    .user-image-preview {
        display: none;
        height: 100%;
        object-fit: cover;
        width: 100%;
    }

    .user-image-remove {
        align-items: center;
        background: #fff;
        border: 1px solid #f3b8bb;
        border-radius: 50%;
        box-shadow: 0 5px 16px rgba(23, 56, 59, .14);
        color: #c8232b;
        display: none;
        height: 36px;
        justify-content: center;
        padding: 0;
        position: absolute;
        right: 10px;
        top: 10px;
        width: 36px;
    }

    .user-image-remove:hover {
        background: #ed1c24;
        border-color: #ed1c24;
        color: #fff;
    }

    .user-image-choose {
        font-family: inherit;
        align-items: center;
        background: #e5f5f6;
        border: 1px solid #b8dde0;
        border-radius: 10px;
        color: #1f6f74;
        cursor: pointer;
        display: flex;
        font-size: 12px;
        font-weight: 800;
        gap: 8px;
        justify-content: center;
        margin-top: 12px;
        min-height: 43px;
        padding: 9px 12px;
        transition: .2s ease;
        width: 100%;
    }

    .user-image-choose:hover {
        background: #2b898f;
        border-color: #2b898f;
        color: #fff;
    }

    .user-image-help {
        color: #84999b;
        font-size: 10px;
        line-height: 1.5;
        margin: 10px 2px 0;
        text-align: center;
    }

    .user-details-panel {
        min-width: 0;
    }

    .user-section-heading {
        border-bottom: 1px solid #e3eff0;
        margin-bottom: 20px;
        padding-bottom: 13px;
    }

    .user-section-heading h2 {
        color: #17383b;
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    .user-section-heading p {
        color: #84999b;
        font-size: 11px;
        margin: 4px 0 0;
    }

    .user-form-grid {
        display: grid;
        gap: 19px;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .user-form-field {
        min-width: 0;
    }

    .user-form-label {
        color: #38585b;
        display: block;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .user-form-required {
        color: #ed1c24;
    }

    .user-form-control,
    .user-form-select {
        background-color: #fff;
        border: 1px solid #cbdcde;
        border-radius: 11px;
        color: #17383b;
        font-size: 13px;
        min-height: 46px;
        outline: none;
        padding: 10px 13px;
        transition: border-color .2s ease, box-shadow .2s ease;
        width: 100%;
    }

    .user-form-control::placeholder {
        color: #9badb0;
    }

    .user-form-control:focus,
    .user-form-select:focus {
        border-color: #2b898f;
        box-shadow: 0 0 0 4px rgba(43, 137, 143, .12);
    }

    .user-form-control.is-invalid,
    .user-form-select.is-invalid {
        border-color: #e45b61;
    }

    .password-field-wrap {
        position: relative;
    }

    .password-field-wrap .user-form-control {
        padding-right: 46px;
    }

    .password-toggle-btn {
        align-items: center;
        background: transparent;
        border: 0;
        border-radius: 8px;
        color: #708789;
        cursor: pointer;
        display: flex;
        height: 36px;
        justify-content: center;
        position: absolute;
        right: 5px;
        top: 5px;
        transition: .2s ease;
        width: 36px;
    }

    .password-toggle-btn:hover,
    .password-toggle-btn:focus {
        background: #e8f6f7;
        color: #2b898f;
        outline: none;
    }

    .user-field-error {
        color: #c8232b;
        display: block;
        font-size: 11px;
        margin-top: 6px;
    }

    .user-form-actions {
        align-items: center;
        border-top: 1px solid #e3eff0;
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 26px;
        padding-top: 20px;
    }

    .user-action-cancel,
    .user-action-save {
        align-items: center;
        border-radius: 10px;
        display: inline-flex;
        font-size: 12px;
        font-weight: 800;
        gap: 8px;
        justify-content: center;
        min-height: 44px;
        padding: 10px 18px;
        text-decoration: none;
        transition: .2s ease;
    }

    .user-action-cancel {
        background: #fff;
        border: 1px solid #cbdcde;
        color: #526b6d;
    }

    .user-action-cancel:hover {
        background: #f1f8f8;
        color: #1f6f74;
    }

    .user-action-save {
        background: linear-gradient(105deg, #1f6f74, #2b898f);
        border: 1px solid #2b898f;
        box-shadow: 0 9px 20px rgba(43, 137, 143, .2);
        color: #fff;
    }

    .user-action-save:hover {
        box-shadow: 0 12px 24px rgba(43, 137, 143, .27);
        transform: translateY(-1px);
    }

    @media (max-width: 991.98px) {
        .user-create-body {
            grid-template-columns: 220px minmax(0, 1fr);
            padding: 22px;
        }
    }

    @media (max-width: 767.98px) {
        .user-create-header {
            padding: 18px;
        }

        .user-create-body {
            gap: 22px;
            grid-template-columns: 1fr;
            padding: 18px;
        }

        .user-photo-panel {
            align-items: center;
            display: grid;
            gap: 16px;
            grid-template-columns: 150px minmax(0, 1fr);
        }

        .user-photo-label {
            grid-column: 1 / -1;
            margin-bottom: -5px;
        }

        .user-image-frame {
            grid-row: span 2;
        }

        .user-image-choose,
        .user-image-help {
            margin: 0;
        }

        .user-image-help {
            text-align: left;
        }
    }

    @media (max-width: 575.98px) {
        .user-create-header {
            align-items: flex-start;
            gap: 14px;
        }

        .user-create-title-icon {
            height: 40px;
            width: 40px;
        }

        .user-create-title {
            font-size: 17px;
        }

        .user-create-subtitle {
            max-width: 210px;
        }

        .user-create-back {
            height: 40px;
            padding: 8px 11px;
        }

        .user-create-back span {
            display: none;
        }

        .user-photo-panel {
            grid-template-columns: 112px minmax(0, 1fr);
            padding: 13px;
        }

        .user-image-placeholder {
            padding: 12px 8px;
        }

        .user-image-placeholder-icon {
            font-size: 20px;
            height: 48px;
            margin-bottom: 7px;
            width: 48px;
        }

        .user-image-placeholder strong {
            font-size: 10px;
        }

        .user-image-placeholder span {
            display: none;
        }

        .user-form-grid {
            grid-template-columns: 1fr;
        }

        .user-form-actions {
            align-items: stretch;
            flex-direction: column-reverse;
        }

        .user-action-cancel,
        .user-action-save {
            width: 100%;
        }
    }

    @media (max-width: 374px) {
        .user-photo-panel {
            display: block;
        }

        .user-image-frame {
            margin: 0 auto;
            max-width: 170px;
        }

        .user-image-choose {
            margin-top: 12px;
        }

        .user-image-help {
            margin-top: 8px;
            text-align: center;
        }
    }
</style>
@endpush

@section('contents')
<div class="user-create-shell">
    <div class="user-create-card">
        <header class="user-create-header">
            <div class="user-create-title-wrap">
                <span class="user-create-title-icon" aria-hidden="true">
                    <i class="fa-solid fa-user-plus"></i>
                </span>
                <div>
                    <h1 class="user-create-title">Create User</h1>
                    <p class="user-create-subtitle">Add a new administrator and assign their access role.</p>
                </div>
            </div>

            <a href="{{ route('users.list') }}" class="user-create-back">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to users</span>
            </a>
        </header>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="user-create-body">
                <aside class="user-photo-panel">
                    <span class="user-photo-label">Profile photo</span>

                    <div class="user-image-frame">
                        <div id="imagePlaceholder" class="user-image-placeholder" aria-hidden="true">
                            <span class="user-image-placeholder-icon"><i class="fa-solid fa-user"></i></span>
                            <strong>No image selected</strong>
                            <span>Add an optional profile photo</span>
                        </div>
                        <img id="imagePreview" src="" alt="Selected profile image preview" class="user-image-preview">
                        <button type="button" id="removeImage" class="user-image-remove" aria-label="Remove selected image">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <input type="hidden" id="userImageUrl" name="image" value="{{ old('image') }}">
                    <button type="button" class="user-image-choose" data-media-picker="userImageUrl" data-media-accept="image">
                        <i class="fa-solid fa-photo-film"></i>
                        <span>Choose from media</span>
                    </button>

                    <p class="user-image-help">Pick an image from the media library, or upload one there.</p>
                    @error('image')<span class="user-field-error">{{ $message }}</span>@enderror
                </aside>

                <section class="user-details-panel">
                    <div class="user-section-heading">
                        <h2>Account information</h2>
                        <p>Fields marked with an asterisk are required.</p>
                    </div>

                    <div class="user-form-grid">
                        <div class="user-form-field">
                            <label for="userName" class="user-form-label">
                                Full name <span class="user-form-required">*</span>
                            </label>
                            <input id="userName" required type="text" name="name"
                                class="user-form-control @error('name') is-invalid @enderror"
                                placeholder="Enter full name" value="{{ old('name') }}" autocomplete="name">
                            @error('name')<span class="user-field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="user-form-field">
                            <label for="userEmail" class="user-form-label">
                                Email address <span class="user-form-required">*</span>
                            </label>
                            <input id="userEmail" required type="email" name="email"
                                class="user-form-control @error('email') is-invalid @enderror"
                                placeholder="name@example.com" value="{{ old('email') }}"
                                autocomplete="email" inputmode="email">
                            @error('email')<span class="user-field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="user-form-field">
                            <label for="userRole" class="user-form-label">
                                Role <span class="user-form-required">*</span>
                            </label>
                            <select id="userRole" required name="role_id"
                                class="user-form-select @error('role_id') is-invalid @enderror">
                                <option value="">Select a role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role_id')<span class="user-field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="user-form-field">
                            <label for="createPassword" class="user-form-label">
                                Password <span class="user-form-required">*</span>
                            </label>
                            <div class="password-field-wrap">
                                <input id="createPassword" required type="password" name="password"
                                    class="user-form-control @error('password') is-invalid @enderror"
                                    placeholder="Minimum 6 characters" autocomplete="new-password">
                                <button type="button" class="password-toggle-btn" data-password-toggle="createPassword"
                                    aria-label="Show password" aria-pressed="false">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                            @error('password')<span class="user-field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="user-form-field">
                            <label for="createPasswordConfirmation" class="user-form-label">
                                Confirm password <span class="user-form-required">*</span>
                            </label>
                            <div class="password-field-wrap">
                                <input id="createPasswordConfirmation" required type="password"
                                    name="password_confirmation" class="user-form-control"
                                    placeholder="Re-enter password" autocomplete="new-password">
                                <button type="button" class="password-toggle-btn"
                                    data-password-toggle="createPasswordConfirmation"
                                    aria-label="Show password" aria-pressed="false">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    @hasPermission('users.store')
                        <div class="user-form-actions">
                            <a href="{{ route('users.list') }}" class="user-action-cancel">Cancel</a>
                            <button type="submit" class="user-action-save">
                                <i class="fa-solid fa-user-plus"></i>
                                <span>Create user</span>
                            </button>
                        </div>
                    @endHasPermission
                </section>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const imageUrl = document.getElementById('userImageUrl');
        const imagePreview = document.getElementById('imagePreview');
        const imagePlaceholder = document.getElementById('imagePlaceholder');
        const removeImage = document.getElementById('removeImage');

        // The image is chosen from the media library; the hidden input holds its URL.
        function showImage(url) {
            if (url) {
                imagePreview.src = url;
                imagePreview.style.display = 'block';
                imagePlaceholder.style.display = 'none';
                removeImage.style.display = 'flex';
            } else {
                imagePreview.removeAttribute('src');
                imagePreview.style.display = 'none';
                imagePlaceholder.style.display = 'flex';
                removeImage.style.display = 'none';
            }
        }

        imageUrl?.addEventListener('change', () => showImage(imageUrl.value));

        removeImage?.addEventListener('click', function() {
            imageUrl.value = '';
            showImage('');
        });

        showImage(imageUrl?.value);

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
