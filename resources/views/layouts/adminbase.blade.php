<!DOCTYPE html>
<html lang="en" data-turbo="false">
    <head>
        @php
            $themeSetting = (($setting ?? null) instanceof \App\Models\Setting)
                ? $setting
                : \App\Models\Setting::firstOrEmpty();
            $theme = \App\Support\ThemeService::fromSetting($themeSetting);
        @endphp
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @auth
            <meta name="media-library-url" content="{{ route('mediaLibrary.library') }}">
            <meta name="media-usages-url" content="{{ route('mediaLibrary.usages') }}">
            <meta name="media-replace-url" content="{{ route('mediaLibrary.replace') }}">
            <meta name="media-destroy-url" content="{{ route('mediaLibrary.destroy') }}">
        @endauth
        <title>@yield('title', 'Dashboard') — {{ $themeSetting->company ?? 'Abahizi CBC' }}</title>
        @if(!empty($themeSetting->logo))
            <link rel="shortcut icon" type="image/x-icon" href="{{ asset('storage/images' . $themeSetting->logo) }}">
        @endif
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="{{ $theme['fonts_href'] }}" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="{{ asset('assets/admin/css/styles.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/admin/css/admin-refine.css') }}?v=20260917v" rel="stylesheet" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.3/font/bootstrap-icons.css">
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

        <style>
            :root {
                --brand-primary: {{ $theme['primary'] }};
                --brand-secondary: {{ $theme['secondary'] }};
                --brand-neutral: {{ $theme['neutral'] }};
                --brand-on-primary: {{ $theme['on_primary'] }};
                --bs-primary: {{ $theme['primary'] }};
                --bs-primary-rgb: {{ $theme['primary_rgb'] }};
                --lux-sans: "{{ $theme['body_font'] }}", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                --lux-serif: "{{ $theme['heading_font'] }}", Georgia, "Times New Roman", serif;
            }

            body {
                font-family: var(--lux-sans);
            }

            .admin-page-header h1,
            .card-header {
                font-family: var(--lux-serif);
            }
        </style>
        @stack('head')
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <button class="btn btn-link btn-sm order-0 ms-2 me-1" id="sidebarToggle" type="button" aria-label="Open menu"><i class="fas fa-bars"></i></button>
            <a class="navbar-brand ps-2 pe-2 d-flex align-items-center gap-2 flex-grow-1 flex-lg-grow-0" href="{{ route('redirects') }}">
                @if(!empty($themeSetting->logo))
                    <img src="{{ asset('storage/images' . $themeSetting->logo) }}" alt="" class="admin-brand-logo" height="32">
                @endif
                <span class="admin-brand-name">{{ $themeSetting->company ?: 'Abahizi CBC' }}</span>
            </a>

            <div class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group">
                    <input class="form-control" type="search" placeholder="Search…" aria-label="Search" autocomplete="off" />
                    <button class="btn btn-primary" type="button" disabled title="Search is not wired yet"><i class="fas fa-search"></i></button>
                </div>
            </div>

            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4 align-items-center">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" id="adminUserDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user fa-fw me-1"></i>
                        <span class="d-none d-lg-inline">{{ Auth::user()->name ?? 'Admin' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminUserDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.profile.edit') }}">My profile</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('home') }}" target="_blank" rel="noopener">View site</a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" data-no-sweet-submit="true">
                                @csrf
                                <button type="submit" class="dropdown-item">Log out</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>

        @yield('content')
        @include('admin.includes.media-library-modal')

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="{{ asset('assets/admin/js/scripts.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
        <script src="{{ asset('assets/admin/js/datatables-simple-demo.js') }}"></script>

        <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
        <script src="{{ asset('assets/admin/js/admin-media.js') }}?v=20261216a"></script>
        <script>
            function initAdminAlerts() {
                if (document.documentElement.hasAttribute('data-turbo-preview')) {
                    return;
                }

                const successMessage = @json(session('success'));
                const errorMessage = @json(session('error'));
                const warningMessage = @json(session('warning'));
                const hasValidationErrors = {{ $errors->any() ? 'true' : 'false' }};
                const pendingFeedback = sessionStorage.getItem('admin:pending-feedback') === '1';
                const pageKey = window.location.pathname + window.location.search;
                const successKey = successMessage ? ('success:' + pageKey + ':' + successMessage) : null;
                const errorKey = errorMessage ? ('error:' + pageKey + ':' + errorMessage) : null;
                const warningKey = warningMessage ? ('warning:' + pageKey + ':' + warningMessage) : null;
                const validationKey = 'validation:' + pageKey;

                if (successMessage && pendingFeedback && sessionStorage.getItem(successKey) !== 'shown') {
                    sessionStorage.setItem(successKey, 'shown');
                    sessionStorage.removeItem('admin:pending-feedback');
                    Swal.fire({
                        icon: 'success',
                        title: 'Saved',
                        text: successMessage,
                        confirmButtonColor: getComputedStyle(document.documentElement).getPropertyValue('--brand-primary') || '#fad200',
                    });
                } else if (errorMessage && pendingFeedback && sessionStorage.getItem(errorKey) !== 'shown') {
                    sessionStorage.setItem(errorKey, 'shown');
                    sessionStorage.removeItem('admin:pending-feedback');
                    Swal.fire({
                        icon: 'error',
                        title: 'Something went wrong',
                        text: errorMessage,
                    });
                } else if (warningMessage && pendingFeedback && sessionStorage.getItem(warningKey) !== 'shown') {
                    sessionStorage.setItem(warningKey, 'shown');
                    sessionStorage.removeItem('admin:pending-feedback');
                    Swal.fire({
                        icon: 'warning',
                        title: 'Notice',
                        text: warningMessage,
                    });
                } else if (hasValidationErrors && sessionStorage.getItem(validationKey) !== 'shown') {
                    sessionStorage.setItem(validationKey, 'shown');
                    sessionStorage.removeItem('admin:pending-feedback');
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation error',
                        text: 'Please correct the highlighted fields and try again.',
                    });
                } else if (!successMessage && !errorMessage && !warningMessage) {
                    sessionStorage.removeItem('admin:pending-feedback');
                }
            }

            function initAdminSubmitFeedback() {
                document.querySelectorAll('form:not([data-no-sweet-submit])').forEach((form) => {
                    if (form.dataset.sweetBound === 'true') {
                        return;
                    }
                    form.dataset.sweetBound = 'true';
                    form.addEventListener('submit', () => {
                        sessionStorage.setItem('admin:pending-feedback', '1');
                        Swal.fire({
                            title: 'Submitting...',
                            text: 'Please wait while we save your changes.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => Swal.showLoading(),
                        });
                    });
                });
            }

            function isHiddenEditorHost($el) {
                const pane = $el.closest('.tab-pane').get(0);
                if (pane && !pane.classList.contains('active') && !pane.classList.contains('show')) {
                    return true;
                }
                const modal = $el.closest('.modal').get(0);
                if (modal && !modal.classList.contains('show')) {
                    return true;
                }
                return false;
            }

            function destroyAdminSummernote(root) {
                if (typeof window.jQuery === 'undefined' || typeof window.jQuery.fn.summernote === 'undefined') {
                    return;
                }
                const $scope = root ? window.jQuery(root) : window.jQuery(document);
                $scope.find('textarea[data-editor="rich"]').each(function () {
                    const $el = window.jQuery(this);
                    if ($el.data('summernote')) {
                        $el.summernote('destroy');
                    }
                    $el.removeAttr('data-editor-ready');
                    $el.removeData('summernote-initialized');
                    $el.nextAll('.note-editor').remove();
                });
            }

            function initAdminSummernote(root) {
                if (typeof window.jQuery === 'undefined' || typeof window.jQuery.fn.summernote === 'undefined') {
                    return;
                }
                const $scope = root ? window.jQuery(root) : window.jQuery(document);
                $scope.find('textarea[data-editor="rich"]').each(function () {
                    const $el = window.jQuery(this);
                    if ($el.hasClass('note-codable') || $el.hasClass('note-input') || $el.closest('.note-editing-area').length) {
                        return;
                    }
                    if ($el.hasClass('swal2-textarea') || $el.closest('.swal2-container').length) {
                        return;
                    }
                    if (!root && isHiddenEditorHost($el)) {
                        return;
                    }
                    if ($el.data('summernote')) {
                        return;
                    }
                    $el.next('.note-editor').remove();
                    $el.removeAttr('data-editor-ready');

                    const isModalEditor = $el.attr('data-editor-modal') === 'true' || $el.closest('.modal').length > 0;
                    const compact = window.innerWidth < 768;
                    $el.summernote({
                        height: compact ? 160 : (isModalEditor ? 180 : 240),
                        placeholder: $el.attr('placeholder') || 'Write content here...',
                        toolbar: compact
                            ? [
                                ['font', ['bold', 'italic', 'underline']],
                                ['para', ['ul', 'ol']],
                                ['insert', ['link']],
                            ]
                            : [
                                ['style', ['style']],
                                ['font', ['bold', 'italic', 'underline', 'clear']],
                                ['para', ['ul', 'ol', 'paragraph']],
                                ['insert', ['link', 'picture']],
                                ['view', ['codeview']]
                            ]
                    });
                    $el.attr('data-editor-ready', '1');
                });
            }

            function initAdminModalCloseControls() {
                document.querySelectorAll('.modal').forEach((modal) => {
                    const header = modal.querySelector('.modal-header');
                    if (header && !header.querySelector('[data-bs-dismiss="modal"]')) {
                        const closeBtn = document.createElement('button');
                        closeBtn.type = 'button';
                        closeBtn.className = 'btn-close';
                        closeBtn.setAttribute('data-bs-dismiss', 'modal');
                        closeBtn.setAttribute('aria-label', 'Close');
                        header.appendChild(closeBtn);
                    }

                    const footer = modal.querySelector('.modal-footer');
                    if (footer && !footer.querySelector('[data-bs-dismiss="modal"]')) {
                        const footerCloseBtn = document.createElement('button');
                        footerCloseBtn.type = 'button';
                        footerCloseBtn.className = 'btn btn-outline-secondary';
                        footerCloseBtn.setAttribute('data-bs-dismiss', 'modal');
                        footerCloseBtn.textContent = 'Close';
                        footer.prepend(footerCloseBtn);
                    }
                });
            }

            // Return to the same page, tab and scroll position after saving.
            function initAdminReturnToPlace() {
                const RETURN_KEY = 'admin:return-place';
                const here = window.location.pathname + window.location.search;

                function activeTabTargets() {
                    return Array.from(document.querySelectorAll('[data-bs-toggle="tab"].active, [data-bs-toggle="pill"].active'))
                        .map((el) => el.getAttribute('data-bs-target') || el.getAttribute('href'))
                        .filter((t) => t && t.startsWith('#'));
                }

                function remember(form) {
                    const pane = form.closest('.tab-pane');
                    const tabs = activeTabTargets();
                    if (pane && pane.id && !tabs.includes('#' + pane.id)) {
                        tabs.push('#' + pane.id);
                    }
                    sessionStorage.setItem(RETURN_KEY, JSON.stringify({ path: here, tabs: tabs, y: window.scrollY }));
                }

                document.querySelectorAll('form').forEach((form) => {
                    if ((form.getAttribute('method') || 'get').toLowerCase() !== 'post' || form.dataset.returnBound) {
                        return;
                    }
                    form.dataset.returnBound = '1';
                    if (!form.querySelector('input[name="_return_to"]')) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = '_return_to';
                        input.value = here;
                        form.appendChild(input);
                    }
                    form.addEventListener('submit', () => remember(form));
                });

                // Links that change something and come back (delete photo, publish…) keep the place too.
                document.addEventListener('click', (event) => {
                    const link = event.target.closest && event.target.closest('a[href]');
                    if (link && /\/(delete|remove|publish|unpublish|toggle|move)/i.test(link.getAttribute('href') || '')) {
                        sessionStorage.setItem(RETURN_KEY, JSON.stringify({ path: here, tabs: activeTabTargets(), y: window.scrollY }));
                    }
                }, true);

                let saved = null;
                try {
                    saved = JSON.parse(sessionStorage.getItem(RETURN_KEY) || 'null');
                } catch (e) {
                    saved = null;
                }
                sessionStorage.removeItem(RETURN_KEY);
                // Only restore when we came straight back to the page that was being edited.
                if (!saved || saved.path !== here || !window.bootstrap) {
                    return;
                }
                (saved.tabs || []).forEach((target) => {
                    const trigger = document.querySelector('[data-bs-toggle="tab"][data-bs-target="' + target + '"], [data-bs-toggle="pill"][data-bs-target="' + target + '"], [data-bs-toggle="tab"][href="' + target + '"], [data-bs-toggle="pill"][href="' + target + '"]');
                    if (trigger) {
                        window.bootstrap.Tab.getOrCreateInstance(trigger).show();
                    }
                });
                if (saved.y > 0) {
                    requestAnimationFrame(() => window.scrollTo({ top: saved.y, behavior: 'instant' }));
                }
            }

            document.addEventListener('DOMContentLoaded', initAdminReturnToPlace);
            document.addEventListener('DOMContentLoaded', initAdminAlerts);
            document.addEventListener('DOMContentLoaded', initAdminSubmitFeedback);
            document.addEventListener('DOMContentLoaded', function () { initAdminSummernote(); });
            document.addEventListener('DOMContentLoaded', initAdminModalCloseControls);
            document.addEventListener('shown.bs.tab', function (event) {
                const selector = event.target && event.target.getAttribute('data-bs-target');
                const pane = selector ? document.querySelector(selector) : null;
                if (pane) {
                    initAdminSummernote(pane);
                }
            });
            document.addEventListener('shown.bs.modal', function (event) {
                if (event.target) {
                    initAdminSummernote(event.target);
                }
            });
        </script>

        @yield('scripts')
        @stack('scripts')
    </body>
</html>
