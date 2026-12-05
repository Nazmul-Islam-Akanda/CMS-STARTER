<!DOCTYPE html>
<html lang="en">

@php
    $settings = $settings ?? null;
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ $settings?->favicon_icon ?: asset('images/default.svg') }}">
    <title>
        {{ ucfirst(request()->segment(1) ?? 'Dashboard') }} | {{ config('app.name') }}
    </title>  
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" />
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker@3.1.0/daterangepicker.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <script>
        /**
         * App-wide messages (SweetAlert2).
         *   showErrorAlert(title, text)             error popup
         *   showSuccessToast(text)                  small toast, top right
         *   showSuccessAfterReload(text)            reload the page, then show the toast
         *   requestErrorMessage(response, action)   a clear reason for a failed fetch()
         *   showRequestError(response, title, action)
         */
        (() => {
            const brand = '#2271b1';
            const hasSwal = () => typeof window.Swal !== 'undefined';
            // Inside an open Bootstrap modal, render the alert in it so the modal's focus trap
            // doesn't steal focus from the alert's buttons.
            const target = () => document.querySelector('.modal.show') || 'body';

            window.showErrorAlert = function (title, text) {
                if (!hasSwal()) { window.alert(`${title}\n\n${text || ''}`); return Promise.resolve(); }
                return Swal.fire({ icon: 'error', title, text, confirmButtonText: 'OK', confirmButtonColor: brand, target: target() });
            };

            window.showSuccessToast = function (text) {
                if (!hasSwal()) return;
                Swal.fire({
                    toast: true, position: 'top-end', icon: 'success', title: text, target: target(),
                    showConfirmButton: false, timer: 3000, timerProgressBar: true,
                });
            };

            window.showSuccessAfterReload = function (text) {
                try { sessionStorage.setItem('appFlashSuccess', text); } catch (error) {}
                window.location.reload();
            };

            // `response` is a fetch Response, or null when the request never reached the server.
            // `action` completes the sentence "You don't have permission to …".
            window.requestErrorMessage = async function (response, action = 'do this') {
                if (!response) return 'Could not reach the server. Check your internet connection and try again.';

                let data = null;
                try { data = await response.clone().json(); } catch (error) {}
                const firstValidationError = data?.errors ? Object.values(data.errors).flat()[0] : null;

                switch (response.status) {
                    case 401: return 'You have been signed out. Please sign in again.';
                    case 403: return `You don't have permission to ${action}. Ask a Super-Admin to give your role access.`;
                    case 404: return 'This item no longer exists. It may have been deleted already — reload the page to see the latest list.';
                    case 419: return 'Your session has expired. Reload the page and try again.';
                    case 422: return firstValidationError || data?.message || 'Some of the information is not valid.';
                    case 429: return 'Too many requests. Please wait a moment and try again.';
                }
                if (response.status >= 500) return 'Something went wrong on the server. Please try again in a moment.';
                return data?.message || `The request failed (error ${response.status}).`;
            };

            window.showRequestError = async function (response, title, action) {
                return window.showErrorAlert(title, await window.requestErrorMessage(response, action));
            };

            document.addEventListener('DOMContentLoaded', () => {
                let message = null;
                try {
                    message = sessionStorage.getItem('appFlashSuccess');
                    sessionStorage.removeItem('appFlashSuccess');
                } catch (error) {}
                if (message) window.showSuccessToast(message);
            });
        })();
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin-theme.css') }}">


    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            transition: transform 0.3s ease-in-out;
            z-index: 100;
        }

        /* Sidebar Hidden */
        .sidebar.hidden {
            transform: translateX(-100%);
        }

        /* Main Content Styling */
        .main-content {
            width: calc(100% - 260px);
            margin-left: 260px;
            transition: width 0.3s ease-in-out, margin-left 0.3s ease-in-out;
        }

        /* When Sidebar is Hidden */
        .main-content.expanded {
            width: 100%;
            margin-left: 0;
        }

        .hamburg {
            display: none;
        }

        /* width */
        ::-webkit-scrollbar {
            width: 5px;
            border-radius: 50px;
        }

        /* Track */
        ::-webkit-scrollbar-track {
            background: #e8f3f4;
            border-radius: 50px;
        }

        /* Handle */
        ::-webkit-scrollbar-thumb {
            background: #2b898f;
            border-radius: 50px;
        }

        /* Handle on hover */
        ::-webkit-scrollbar-thumb:hover {
            background: #1f6f74;
        }


        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .sidebar {
                width: 260px;
                height: 100vh;
                position: fixed;
                top: 0;
                left: -260px;
                transition: left 0.3s ease-in-out;
            }

            .sidebar.show {
                left: 0;
            }

            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 99;
            }

            .overlay.show {
                display: block;
            }

            .main-content {
                width: 100%;
                margin-left: 0;
            }

            .hamburg {
                display: block;
            }
        }
    </style>

    @stack('css')

</head>

<body class="">
    <div class="overlay" id="overlay"></div>
    <div class="flex w-full">
        <!-- Sidebar -->


        @include('partials.sidebar')

        <!-- Main Content -->
        <div id="mainContent" class="main-content h-screen bg-slate-100">


            @include('partials.header')
            <!-- main content  -->

            @php
                $useUnifiedAdminTheme = request()->routeIs(
                    'user.dashboard',
                    'user.roles.*',
                    'profile.*',
                    'users.*',
                    'business-settings.*',
                    'error-logs.*'
                );
            @endphp

            <div class="p-4 bg-white min-h-full rounded-xl {{ $useUnifiedAdminTheme ? 'admin-theme-content' : '' }}">
                @yield('contents')
            </div>


        </div>
    </div>


    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker@3.1.0/daterangepicker.min.js"></script>

    <script>
        const sidebar = document.getElementById("sidebar");
        const mainContent = document.getElementById("mainContent");
        const sidebarToggle = document.getElementById("sidebarToggle");
        const closeSidebar = document.getElementById("closeSidebar");
        const overlay = document.getElementById("overlay");

        function scrollActiveSidebarItem(behavior = "auto") {
            const menu = sidebar?.querySelector(".sidebar-menu-scroll");
            const activeItem = menu?.querySelector(".sidebar-submenu-link.is-active")
                || menu?.querySelector(".sidebar-nav-item.is-active");

            if (!menu || !activeItem) return;

            const menuRect = menu.getBoundingClientRect();
            const itemRect = activeItem.getBoundingClientRect();
            const itemTop = menu.scrollTop + itemRect.top - menuRect.top;
            const centeredTop = itemTop - ((menu.clientHeight - itemRect.height) / 2);

            menu.scrollTo({
                top: Math.max(0, centeredTop),
                behavior,
            });
        }

        function showSidebar() {
            sidebar.classList.add("show");
            overlay.classList.add("show");
            requestAnimationFrame(() => scrollActiveSidebarItem("smooth"));
        }

        function hideSidebar() {
            sidebar.classList.remove("show");
            overlay.classList.remove("show");
        }

        sidebarToggle.addEventListener("click", showSidebar);
        closeSidebar.addEventListener("click", hideSidebar);
        overlay.addEventListener("click", hideSidebar);

        window.addEventListener("resize", function() {
            if (window.innerWidth > 768) {
                hideSidebar();
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const toggles = document.querySelectorAll('[data-toggle]');

            toggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    // Prevent collapsing when clicking inside content
                    if (e.target.closest('[data-target]')) return;

                    const targetName = toggle.getAttribute('data-toggle');
                    const content = toggle.querySelector(`[data-target="${targetName}"]`);
                    const dropArrow = toggle.querySelector('.drop-arrow')
                    if (content) {
                        content.classList.toggle('hidden');
                        dropArrow.classList.toggle('rotate-180');
                    }
                });
            });
        });

        document.addEventListener("DOMContentLoaded", () => {
            requestAnimationFrame(() => {
                requestAnimationFrame(() => scrollActiveSidebarItem());
            });
        });
    </script>

    

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="{{ asset('tinymce/tinymce.min.js') }}"></script>
    {!! Toastr::message() !!}
    @include('partials.toast-feedback')
     <script>
        // Shared TinyMCE settings: images come only from the media library.
        // Pasting or dropping image files (which would embed them in the content) is blocked.
        window.tinymceMediaOptions = {
            paste_data_images: false,
            automatic_uploads: false,
            block_unsupported_drop: true,
            image_uploadtab: false,
            file_picker_types: 'image',
            file_picker_callback: function(callback, value, meta) {
                if (meta.filetype === 'image' && window.openMediaPicker) {
                    window.openMediaPicker({ accept: 'image', callback: url => callback(url) });
                }
            },
        };

        tinymce.init({
            ...window.tinymceMediaOptions,
            selector: '#content',
            height: 350,
            menubar: false,
            plugins: [
                'advlist autolink lists link image charmap preview anchor',
                'searchreplace visualblocks code fullscreen',
                'insertdatetime media table paste code help wordcount'
            ],
            toolbar: 'undo redo | formatselect | bold italic backcolor | \
                    alignleft aligncenter alignright alignjustify | \
                    bullist numlist outdent indent | removeformat | help',
            forced_root_block: false,
        });
    </script>
    
    @stack('js')

    <script>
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

            document.querySelectorAll('img').forEach((image) => {
                if (image.complete && image.naturalWidth === 0
                    && !image.dataset.defaultFallbackApplied
                    && image.src !== fallbackImage) {
                    image.dataset.defaultFallbackApplied = 'true';
                    image.src = fallbackImage;
                }
            });
        })();
    </script>

    @include('media.partials.picker')
</body>

</html>
