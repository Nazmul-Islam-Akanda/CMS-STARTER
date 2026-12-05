<!DOCTYPE html>
<html lang="en">

@php
    $settings = $settings ?? null;
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ $settings?->favicon_icon ?: asset('images/default.svg') }}">
    <title>{{ env('APP_NAME') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        /*
         * Prevent browser autofill from changing the field background/text
         * and causing the value to overlap or visually break after reload.
         */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-text-fill-color: #0f172a !important;
            -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
            box-shadow: 0 0 0 1000px #ffffff inset !important;
            transition: background-color 9999s ease-out 0s;
            caret-color: #0f172a;
        }

        .page-background {
            background:
                radial-gradient(circle at 12% 18%, rgba(43, 137, 143, 0.10), transparent 28%),
                radial-gradient(circle at 88% 82%, rgba(20, 184, 166, 0.08), transparent 30%),
                linear-gradient(135deg, #f7fbfb 0%, #eefbf7 48%, #f6fffc 100%);
        }

        .grid-pattern {
            background-image:
                linear-gradient(rgba(43, 137, 143, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(43, 137, 143, 0.035) 1px, transparent 1px);
            background-size: 32px 32px;
        }

        .login-card {
            box-shadow:
                0 24px 70px rgba(43, 137, 143, 0.12),
                0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .form-input {
            min-height: 52px;
        }

        .form-input:focus {
            border-color: #2b898f;
            box-shadow: 0 0 0 4px rgba(43, 137, 143, 0.12);
        }

        .login-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(43, 137, 143, 0.22);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .brand-logo {
            background: #ffffff;
            border: 1px solid #c5e5e7;
            border-radius: 999px;
            box-shadow: 0 12px 30px rgba(43, 137, 143, 0.18);
            height: 104px;
            object-fit: cover;
            width: 104px;
        }

        .brand-logo-mobile {
            height: 64px;
            width: 64px;
        }

        /* Compact hospital portal layout */
        .portal-card {
            border: 0 !important;
            border-radius: 28px !important;
            box-shadow: 0 30px 90px rgba(24, 95, 101, .18), 0 8px 24px rgba(15, 23, 42, .06);
            max-width: 590px !important;
            position: relative;
        }

        .portal-card::before {
            background: linear-gradient(90deg, #ed1c24 0 23%, #f9ae3b 23% 39%, #19afd0 39% 100%);
            content: '';
            height: 6px;
            inset: 0 0 auto;
            position: absolute;
            z-index: 3;
        }

        .portal-layout { display: block !important; }

        .portal-brand {
            background: linear-gradient(125deg, #185f65 0%, #2b898f 64%, #239aa7 100%) !important;
            display: block !important;
            min-height: 0 !important;
            padding: 34px 40px !important;
        }

        .portal-brand::after {
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 50%;
            content: '';
            height: 230px;
            position: absolute;
            right: -95px;
            top: -105px;
            width: 230px;
        }

        .portal-brand > .absolute { opacity: .18; }

        .portal-brand-content {
            align-items: center;
            display: grid;
            gap: 24px;
            grid-template-columns: 96px 1fr;
            position: relative;
            z-index: 1;
        }

        .portal-brand .brand-logo {
            border: 3px solid rgba(255,255,255,.9);
            box-shadow: 0 14px 32px rgba(7, 50, 54, .28);
            height: 96px;
            width: 96px;
        }

        .portal-brand-copy { margin-top: 0 !important; }

        .portal-brand-copy p:first-child {
            color: #bcebf0 !important;
            margin-bottom: 8px !important;
        }

        .portal-brand-copy h1 {
            color: #fff !important;
            font-size: 25px !important;
            line-height: 1.2 !important;
        }

        .portal-brand-copy p:last-child {
            color: rgba(255,255,255,.72) !important;
            font-size: 12px !important;
            line-height: 1.6 !important;
            margin-top: 10px !important;
        }

        .portal-security { display: none !important; }

        .portal-form {
            min-height: 0 !important;
            padding: 40px 48px 38px !important;
        }

        .portal-form > div { max-width: none !important; }
        .portal-form .brand-logo-mobile { display: none !important; }

        .portal-form::before {
            background: #f9ae3b;
            border-radius: 50%;
            content: '';
            height: 10px;
            position: absolute;
            right: 30px;
            top: 28px;
            width: 10px;
        }

        .portal-form::after {
            background: #ed1c24;
            border-radius: 50%;
            content: '';
            height: 7px;
            position: absolute;
            right: 48px;
            top: 31px;
            width: 7px;
        }

        @media (max-width: 640px) {
            .portal-card { border-radius: 22px !important; }
            .portal-brand { padding: 28px 26px !important; }
            .portal-brand-content { gap: 16px; grid-template-columns: 72px 1fr; }
            .portal-brand .brand-logo { height: 72px; width: 72px; }
            .portal-brand-copy h1 { font-size: 19px !important; }
            .portal-brand-copy p:last-child { display: none; }
            .portal-form { min-height: 0 !important; padding: 34px 26px 30px !important; }
        }
    </style>
</head>

<body class="min-h-screen page-background text-slate-900">
    <div class="fixed inset-0 grid-pattern pointer-events-none"></div>

    <main class="relative z-10 min-h-screen flex items-center justify-center px-4 py-10 sm:px-6">
        <div class="portal-card w-full max-w-5xl overflow-hidden rounded-3xl border border-teal-100 bg-white login-card">
            <div class="portal-layout grid lg:grid-cols-[1.05fr_0.95fr]">
                {{-- Branding / introduction panel --}}
                <section
                    class="portal-brand relative hidden min-h-[640px] overflow-hidden bg-gradient-to-br from-teal-50 via-teal-50 to-white p-12 lg:flex lg:flex-col lg:justify-between">
                    <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-teal-200/40"></div>
                    <div class="absolute -bottom-20 -left-20 h-72 w-72 rounded-full bg-teal-200/35"></div>

                    <div class="portal-brand-content relative">
                        <img src="{{ $settings?->logo ?: asset('images/default.svg') }}"
                            alt="{{ $settings?->business_name ?: config('app.name') }} logo" class="brand-logo">

                        <div class="portal-brand-copy mt-16 max-w-md">
                            <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-teal-700">
                                Administration
                            </p>

                            <h1 class="text-4xl font-extrabold leading-tight tracking-tight text-slate-950">
                                {{ $settings->business_name ?? config('app.name') }}
                            </h1>

                            <p class="mt-5 text-base leading-7 text-slate-600">
                                Secure access to manage CMS settings and content.
                            </p>
                        </div>
                    </div>

                    <div class="portal-security relative rounded-2xl border border-teal-100 bg-white/80 p-5 backdrop-blur">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                    </path>
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-slate-900">Secure admin access</p>
                                <p class="mt-0.5 text-xs text-slate-500">Authorized administrators only</p>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Login form --}}
                <section class="portal-form relative flex min-h-[640px] items-center px-6 py-10 sm:px-10 lg:px-12">
                    <div class="mx-auto w-full max-w-md">
                        <img src="{{ $settings?->logo ?: asset('images/default.svg') }}"
                            alt="{{ $settings?->business_name ?: config('app.name') }} logo"
                            class="brand-logo brand-logo-mobile mb-8 lg:hidden">

                        <div class="mb-8">
                            <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-teal-700">
                                Admin Portal
                            </p>

                            <h2 class="text-3xl font-extrabold tracking-tight text-slate-950">
                                Welcome back
                            </h2>

                            <p class="mt-2 text-sm leading-6 text-slate-500">
                                Sign in with your administrator account to continue.
                            </p>
                        </div>

                        @if (session('error'))
                            <div
                                class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                                <div class="flex items-start gap-3">
                                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.667 1.73-3L13.73 4c-.77-1.333-2.69-1.333-3.46 0L3.34 16c-.77 1.333.19 3 1.73 3z">
                                        </path>
                                    </svg>

                                    <p>{{ session('error') }}</p>
                                </div>
                            </div>
                        @endif
                        @if ($errors->any())
                            <div
                                class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                                <div class="flex items-start gap-3">
                                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.667 1.73-3L13.73 4c-.77-1.333-2.69-1.333-3.46 0L3.34 16c-.77 1.333.19 3 1.73 3z">
                                        </path>
                                    </svg>

                                    <ul class="space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('doLogin') }}" method="POST" novalidate>
                            @csrf

                            <div class="mb-5">
                                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Email address <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">
                                    <div
                                        class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 12H8m8 0l-4-4m4 4l-4 4M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>

                                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                                        autocomplete="username" inputmode="email" required
                                        class="form-input w-full rounded-xl border border-slate-200 bg-white py-3 pl-12 pr-4 text-sm font-medium text-slate-900 outline-none transition placeholder:text-slate-400"
                                        placeholder="admin@example.com">
                                </div>

                                @error('email')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-5">
                                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Password <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">
                                    <div
                                        class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                            </path>
                                        </svg>
                                    </div>

                                    <input id="password" name="password" type="password"
                                        autocomplete="current-password" required
                                        class="form-input w-full rounded-xl border border-slate-200 bg-white py-3 pl-12 pr-12 text-sm font-medium text-slate-900 outline-none transition placeholder:text-slate-400"
                                        placeholder="Enter your password">

                                    <button type="button" onclick="togglePassword()"
                                        aria-label="Show or hide password"
                                        class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 transition hover:text-teal-700 focus:outline-none">
                                        <svg id="eye-open" class="h-5 w-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>

                                        <svg id="eye-closed" class="hidden h-5 w-5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21">
                                            </path>
                                        </svg>
                                    </button>
                                </div>

                                @error('password')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-6 flex items-center">
                                <input id="remember_token" value="1" type="checkbox" name="remember_me"
                                    {{ old('remember_me') ? 'checked' : '' }}
                                    class="h-4 w-4 cursor-pointer rounded border-slate-300 text-teal-600 focus:ring-teal-500">

                                <label for="remember_token"
                                    class="ml-2 cursor-pointer select-none text-sm font-medium text-slate-600">
                                    Remember me
                                </label>
                            </div>

                            <button type="submit"
                                class="login-button flex w-full items-center justify-center rounded-xl bg-teal-600 px-5 py-3.5 text-sm font-bold text-white shadow-sm transition duration-200 hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-100">
                                Sign In
                            </button>
                        </form>

                        <p class="mt-8 text-center text-xs leading-5 text-slate-400">
                            © {{ date('Y') }} {{ $settings->business_name ?? config('app.name') }}. All rights reserved.
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', isHidden);
            eyeClosed.classList.toggle('hidden', !isHidden);
        }

        (() => {
            const fallbackImage = @json(asset('images/default.svg'));

            document.addEventListener('error', (event) => {
                const image = event.target;

                if (image instanceof HTMLImageElement
                    && !image.dataset.defaultFallbackApplied
                    && image.src !== fallbackImage) {
                    image.dataset.defaultFallbackApplied = 'true';
                    image.src = fallbackImage;
                }
            }, true);
        })();
    </script>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    @include('partials.toast-feedback')
</body>

</html>
