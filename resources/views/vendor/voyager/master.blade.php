<!DOCTYPE html>
<html lang="{{ config('app.locale') }}" dir="{{ __('voyager::generic.is_rtl') == 'true' ? 'rtl' : 'ltr' }}">

<head>
    <title>@yield('page_title', setting('admin.title') . ' - ' . setting('admin.description'))</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="assets-path" content="{{ route('voyager.voyager_assets') }}" />

    <!-- Open Sans (self-host) -->
    <link href="{{ asset('vendor/open-sans/open-sans.css') }}" rel="stylesheet">

    <!-- Favicon -->
    <?php $admin_favicon = Voyager::setting('admin.favicon_image', ''); ?>
    @if ($admin_favicon == '')
        <link rel="shortcut icon" href="{{ voyager_asset('images/logo-icon.png') }}" type="image/png">
    @else
        <link rel="shortcut icon" href="{{ Voyager::image($admin_favicon) }}" type="image/png">
    @endif

    <!-- App CSS -->
    <link rel="stylesheet" href="{{ voyager_asset('css/app.css') }}">
    @if (config('centinela.user_manual.enabled'))
        <link rel="stylesheet" href="{{ asset('css/centinela-user-manual.css') }}?v={{ filemtime(public_path('css/centinela-user-manual.css')) }}">
    @endif

    @yield('css')
    @if (__('voyager::generic.is_rtl') == 'true')
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap-rtl/bootstrap-rtl.css') }}">
        <link rel="stylesheet" href="{{ voyager_asset('css/rtl.css') }}">
    @endif

    <!-- Few Dynamic Styles -->
    <style type="text/css">
        .voyager .side-menu .navbar-header {
            background: {{ config('voyager.primary_color', '#22A7F0') }};
            border-color: {{ config('voyager.primary_color', '#22A7F0') }};
        }

        .widget .btn-primary {
            border-color: {{ config('voyager.primary_color', '#22A7F0') }};
        }

        .widget .btn-primary:focus,
        .widget .btn-primary:hover,
        .widget .btn-primary:active,
        .widget .btn-primary.active,
        .widget .btn-primary:active:focus {
            background: {{ config('voyager.primary_color', '#22A7F0') }};
        }

        .voyager .breadcrumb a {
            color: {{ config('voyager.primary_color', '#22A7F0') }};
        }

        :root {
            --imagen-de-fondo: url('{{ $adminBackgroundImageUrl }}');
        }
    </style>

    @if (!empty(config('voyager.additional_css')))<!-- Additional CSS -->
        @foreach (config('voyager.additional_css') as $css)
            <link rel="stylesheet" type="text/css" href="{{ asset($css) }}">
        @endforeach
    @endif

    @yield('head')
</head>

<body class="voyager @if (isset($dataType) && isset($dataType->slug)) {{ $dataType->slug }} @endif">

    <div id="voyager-loader">
        <?php $admin_loader_img = Voyager::setting('admin.loader', ''); ?>
        @if ($admin_loader_img == '')
            <img src="{{ voyager_asset('images/logo-icon.png') }}" alt="Voyager Loader">
        @else
            <img src="{{ Voyager::image($admin_loader_img) }}" alt="Voyager Loader">
        @endif
    </div>

    <?php
    //Comentada solución de bug Auth:user() is null, para probarla cuando suceda
    if (Auth::user()) {
        if (\Illuminate\Support\Str::startsWith(Auth::user()->avatar, 'http://') || \Illuminate\Support\Str::startsWith(Auth::user()->avatar, 'https://')) {
            $user_avatar = Auth::user()->avatar;
        } else {
            $user_avatar = Voyager::image(Auth::user()->avatar);
        }
    } else {
        header('Location: ' . route('voyager.login'));
        exit();
    }
    ?>

    <div class="app-container">
        <div class="fadetoblack visible-xs"></div>
        <div class="row content-container">
            @include('voyager::dashboard.navbar')
            @include('voyager::dashboard.sidebar')
            <script>
                (function() {
                    var appContainer = document.querySelector('.app-container'),
                        sidebar = appContainer.querySelector('.side-menu'),
                        navbar = appContainer.querySelector('nav.navbar.navbar-top'),
                        loader = document.getElementById('voyager-loader'),
                        hamburgerMenu = document.querySelector('.hamburger'),
                        sidebarTransition = sidebar.style.transition,
                        navbarTransition = navbar.style.transition,
                        containerTransition = appContainer.style.transition;

                    sidebar.style.WebkitTransition = sidebar.style.MozTransition = sidebar.style.transition =
                        appContainer.style.WebkitTransition = appContainer.style.MozTransition = appContainer.style.transition =
                        navbar.style.WebkitTransition = navbar.style.MozTransition = navbar.style.transition = 'none';

                    if (window.innerWidth > 768 && window.localStorage && window.localStorage['voyager.stickySidebar'] ==
                        'true') {
                        appContainer.className += ' expanded no-animation';
                        loader.style.left = (sidebar.clientWidth / 2) + 'px';
                        hamburgerMenu.className += ' is-active no-animation';
                    }

                    navbar.style.WebkitTransition = navbar.style.MozTransition = navbar.style.transition = navbarTransition;
                    sidebar.style.WebkitTransition = sidebar.style.MozTransition = sidebar.style.transition = sidebarTransition;
                    appContainer.style.WebkitTransition = appContainer.style.MozTransition = appContainer.style.transition =
                        containerTransition;
                })();
            </script>
            <!-- Main Content -->
            <div class="container-fluid">
                <div class="side-body padding-top">
                    @yield('page_header')
                    <div id="voyager-notifications"></div>
                    @hasSection('hide_gradient_bg')
                    @else
                        @include('voyager::partials.gradient-bg')
                    @endif
                    @yield('content')
                </div>
            </div>
        </div>
        @include('voyager::partials.app-footer')
    </div>

    @php $chatIaAccess = \App\Helpers\ModuleAccess::canAccess('chat_ia'); @endphp
    @if (config('centinela.chat_ia.enabled') && $chatIaAccess)
        @livewire('chat-ia.drawer')
    @endif

    @if (config('centinela.user_manual.enabled') && \App\Helpers\ModuleAccess::canAccess('manual_usuario'))
        <div
            id="user-manual-drawer"
            class="user-manual-drawer"
            role="dialog"
            aria-modal="true"
            aria-labelledby="user-manual-title"
            aria-describedby="user-manual-summary"
            aria-hidden="true"
            inert
        >
            <div class="user-manual-drawer__header">
                <div class="user-manual-drawer__heading">
                    <span class="user-manual-drawer__mark" aria-hidden="true">
                        <x-um-icon name="help" />
                    </span>
                    <div class="user-manual-drawer__titles">
                        <div class="user-manual-drawer__eyebrow">Ayuda contextual</div>
                        <div class="user-manual-drawer__title" id="user-manual-title">Ayuda</div>
                        <div class="user-manual-drawer__summary" id="user-manual-summary" hidden></div>
                        <div class="user-manual-drawer__meta" id="user-manual-meta" hidden></div>
                    </div>
                </div>
                <div class="user-manual-drawer__actions">
                    <a href="{{ route('user-manual.index') }}" class="user-manual-drawer__link"
                        id="user-manual-index-link">
                        <x-um-icon name="book-open" />
                        <span>Índice</span>
                    </a>
                    <a href="#" target="_blank" rel="noopener" class="user-manual-drawer__link"
                        id="user-manual-full-link" hidden>
                        <span>Abrir</span>
                        <x-um-icon name="arrow-up-right" />
                    </a>
                    <button type="button" class="user-manual-drawer__close" id="user-manual-close" aria-label="Cerrar ayuda">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
            </div>
            <div class="user-manual-drawer__body user-manual-content" id="user-manual-body" aria-live="polite" aria-busy="true">
                <div class="um-skeleton" aria-hidden="true">
                    <div class="um-skeleton__line um-skeleton__line--title"></div>
                    <div class="um-skeleton__line"></div>
                    <div class="um-skeleton__line um-skeleton__line--short"></div>
                    <div class="um-skeleton__line um-skeleton__line--title um-skeleton__line--spaced"></div>
                    <div class="um-skeleton__line"></div>
                    <div class="um-skeleton__line um-skeleton__line--medium"></div>
                </div>
            </div>
        </div>
        <div id="user-manual-backdrop" class="user-manual-backdrop" style="display:none;"></div>
    @endif


    <!-- Javascript Libs -->


    <script type="text/javascript" src="{{ voyager_asset('js/app.js') }}"></script>
    @include('partials.prevent-number-input-wheel-scroll')

    @if (config('centinela.user_manual.enabled'))
        @php
            $userManualPageRouteName = Route::currentRouteName();
        @endphp
        <script>
            (function() {
                let mermaidPromise = null;

                function loadMermaid() {
                    if (window.mermaid) return Promise.resolve(window.mermaid);
                    if (mermaidPromise) return mermaidPromise;

                    mermaidPromise = new Promise((resolve, reject) => {
                        const script = document.createElement('script');
                        script.src = @json(asset('vendor/mermaid/mermaid.min.js'));
                        script.defer = true;
                        script.onload = () => resolve(window.mermaid);
                        script.onerror = reject;
                        document.head.appendChild(script);
                    });

                    return mermaidPromise;
                }

                async function renderMermaid(rootEl) {
                    if (!rootEl) return;
                    const nodes = rootEl.querySelectorAll('.mermaid');
                    if (!nodes || nodes.length === 0) return;

                    try {
                        const mermaid = await loadMermaid();
                        mermaid.initialize({
                            startOnLoad: false,
                            theme: 'neutral',
                            securityLevel: 'strict',
                        });
                        await mermaid.run({
                            nodes: Array.from(nodes),
                        });
                    } catch (err) {
                        console.error('[user-manual] Error al renderizar Mermaid:', err);
                    }
                }

                function escapeHtml(str) {
                    return String(str)
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');
                }

                function setupUserManualDrawer() {
                    const openBtn = document.getElementById('user-manual-open');
                    const drawer = document.getElementById('user-manual-drawer');
                    const backdrop = document.getElementById('user-manual-backdrop');
                    const closeBtn = document.getElementById('user-manual-close');
                    const body = document.getElementById('user-manual-body');
                    const title = document.getElementById('user-manual-title');
                    const fullLink = document.getElementById('user-manual-full-link');
                    const summary = document.getElementById('user-manual-summary');
                    const meta = document.getElementById('user-manual-meta');
                    const indexUrl = @json(route('user-manual.index'));
                    const errorIcon = @json(\App\Support\UserManual\UserManualIcon::render('alert-triangle', 'um-icon'));
                    let lastFocusedElement = null;
                    let requestToken = 0;

                    if (!openBtn || !drawer || !backdrop || !closeBtn || !body || !title || !fullLink || !summary || !meta) {
                        return;
                    }

                    function focusableElements() {
                        return Array.from(drawer.querySelectorAll(
                            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
                        )).filter((element) => element.getClientRects().length > 0);
                    }

                    function setSummary(value) {
                        const text = typeof value === 'string' ? value.trim() : '';
                        summary.textContent = text;
                        summary.hidden = text === '';
                    }

                    function setMeta(metaData) {
                        const parts = [];
                        if (metaData && typeof metaData.updated_at === 'string' && metaData.updated_at.trim() !== '') {
                            parts.push('Actualizado ' + metaData.updated_at.trim());
                        }
                        if (metaData && typeof metaData.owner === 'string' && metaData.owner.trim() !== '') {
                            parts.push(metaData.owner.trim());
                        }
                        meta.textContent = parts.join(' · ');
                        meta.hidden = parts.length === 0;
                    }

                    function setOpen(isOpen) {
                        if (isOpen === drawer.classList.contains('is-open')) {
                            return;
                        }

                        if (isOpen) {
                            lastFocusedElement = document.activeElement instanceof HTMLElement && document.activeElement !== document.body
                                ? document.activeElement
                                : openBtn;
                        } else {
                            requestToken++;
                        }

                        drawer.classList.toggle('is-open', isOpen);
                        drawer.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
                        drawer.toggleAttribute('inert', !isOpen);
                        backdrop.style.display = isOpen ? 'block' : 'none';
                        openBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                        document.body.classList.toggle('um-drawer-open', isOpen);

                        if (isOpen) {
                            closeBtn.focus();
                        } else {
                            const target = lastFocusedElement && document.contains(lastFocusedElement)
                                ? lastFocusedElement
                                : openBtn;
                            target.focus();
                        }
                    }

                    function showSkeleton() {
                        body.setAttribute('aria-busy', 'true');
                        body.innerHTML =
                            '<div class="um-skeleton" aria-hidden="true">' +
                            '<div class="um-skeleton__line um-skeleton__line--title"></div>' +
                            '<div class="um-skeleton__line"></div>' +
                            '<div class="um-skeleton__line um-skeleton__line--short"></div>' +
                            '<div class="um-skeleton__line um-skeleton__line--title um-skeleton__line--spaced"></div>' +
                            '<div class="um-skeleton__line"></div>' +
                            '<div class="um-skeleton__line um-skeleton__line--medium"></div>' +
                            '</div>';
                    }

                    function showError(message) {
                        body.setAttribute('aria-busy', 'false');
                        body.innerHTML =
                            '<div class="um-state um-state--error">' +
                            '<div class="um-state__icon" aria-hidden="true">' + errorIcon + '</div>' +
                            '<div class="um-state__title">No se pudo cargar la ayuda</div>' +
                            '<div class="um-state__text">' + escapeHtml(message) + '</div>' +
                            '<a class="um-button" href="' + escapeHtml(indexUrl) + '"><span>Ir al índice</span></a>' +
                            '</div>';
                    }

                    async function loadContext() {
                        const token = ++requestToken;
                        showSkeleton();
                        title.textContent = 'Ayuda';
                        setSummary('');
                        setMeta(null);
                        fullLink.hidden = true;
                        fullLink.removeAttribute('href');

                        const url = new URL('{{ route('user-manual.context') }}', window.location.origin);
                        url.searchParams.set('path', window.location.pathname);
                        @if (is_string($userManualPageRouteName) && $userManualPageRouteName !== '')
                            url.searchParams.set('route_name', @json($userManualPageRouteName));
                        @endif

                        try {
                            const res = await fetch(url.toString(), {
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            });
                            if (!res.ok) {
                                throw new Error('HTTP ' + res.status);
                            }
                            const data = await res.json();
                            if (token !== requestToken) {
                                return;
                            }

                            title.textContent = data.title ? String(data.title) : 'Ayuda';
                            setSummary(data.meta && data.meta.summary);
                            setMeta(data.meta || null);
                            body.innerHTML = data.html ? String(data.html) : '';
                            body.setAttribute('aria-busy', 'false');

                            if (!data.html) {
                                body.innerHTML = '<div class="um-state"><div class="um-state__title">No hay manual disponible</div>' +
                                    '<p class="um-state__text">Esta pantalla todavía no tiene una ficha.</p></div>';
                            }

                            if (data.url) {
                                fullLink.href = data.url;
                                fullLink.hidden = false;
                            }

                            renderMermaid(body);
                        } catch (e) {
                            if (token !== requestToken) {
                                return;
                            }
                            showError(e && e.message ? e.message : e);
                        }
                    }

                    openBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        setOpen(true);
                        loadContext();
                    });

                    closeBtn.addEventListener('click', function() {
                        setOpen(false);
                    });

                    backdrop.addEventListener('click', function() {
                        setOpen(false);
                    });

                    document.addEventListener('keydown', function(e) {
                        if (!drawer.classList.contains('is-open')) {
                            return;
                        }

                        if (e.key === 'Escape') {
                            e.preventDefault();
                            setOpen(false);
                            return;
                        }

                        if (e.key !== 'Tab') {
                            return;
                        }

                        const focusable = focusableElements();
                        if (focusable.length === 0) {
                            e.preventDefault();
                            return;
                        }

                        const first = focusable[0];
                        const last = focusable[focusable.length - 1];
                        if (e.shiftKey && document.activeElement === first) {
                            e.preventDefault();
                            last.focus();
                        } else if (!e.shiftKey && document.activeElement === last) {
                            e.preventDefault();
                            first.focus();
                        } else if (!drawer.contains(document.activeElement)) {
                            e.preventDefault();
                            first.focus();
                        }
                    });
                }

                document.addEventListener('DOMContentLoaded', function() {
                    setupUserManualDrawer();
                    renderMermaid(document.querySelector('.user-manual-content'));
                });
            })();
        </script>
    @endif

    <script>
        @if (Session::has('alerts'))
            let alerts = {!! json_encode(Session::get('alerts')) !!};
            helpers.displayAlerts(alerts, toastr);
        @endif

        @if (Session::has('message'))

            // TODO: change Controllers to use AlertsMessages trait... then remove this
            var alertType = {!! json_encode(Session::get('alert-type', 'info')) !!};
            var alertMessage = {!! json_encode(Session::get('message')) !!};
            var alerter = toastr[alertType];

            if (alerter) {
                alerter(alertMessage);
            } else {
                toastr.error("toastr alert-type " + alertType + " is unknown");
            }
        @endif
    </script>
    @include('voyager::media.manager')
    @yield('javascript')
    {{-- SDD-260: registra todos los .modal de /admin (constructor BREAD, database, etc.) --}}
    @include('partials.voyager.bootstrap-modal-stack', ['autoRegisterAll' => true])
    @stack('javascript')
    @if (!empty(config('voyager.additional_js')))<!-- Additional Javascript -->
        @foreach (config('voyager.additional_js') as $js)
            <script type="text/javascript" src="{{ asset($js) }}"></script>
        @endforeach
    @endif
    <script>
        document.addEventListener('livewire:init', function() {
            Livewire.hook('request', ({
                fail
            }) => {
                if (fail && (fail.status === 401 || fail.status === 419)) {
                    window.location.href = '{{ route('login', ['session_expired' => 1]) }}';
                }
            });

            Livewire.on('toast', ({
                type,
                message
            }) => {
                if (typeof toastr === 'undefined') {
                    return;
                }

                const t = typeof type === 'string' ? type : 'info';
                const msg = typeof message === 'string' ? message : '';

                if (!msg) {
                    return;
                }

                if (typeof toastr[t] === 'function') {
                    toastr[t](msg);
                } else {
                    toastr.info(msg);
                }
            });
        });
    </script>

    <x-upload-size-guard-script />

</body>

</html>
