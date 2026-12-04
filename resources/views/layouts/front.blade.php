<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'FoodGrids' }}</title>

    @vite('resources/js/front.js')

    <link rel="preload" href="{{ asset('assets/fonts/LineIcons.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght=400;600;700;800&display=swap" rel="stylesheet">

    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-authenticated="{{ auth()->check() ? '1' : '0' }}">

{{-- Navbar --}}
@php
    $isMenuPage = request()->routeIs('restaurant.menu.index');
    $isHomePage = request()->routeIs('restaurant.home');
    $alternateLocale = app()->getLocale() === 'ar' ? 'en' : 'ar';
    $languageUrl = route(request()->route()->getName(), array_merge(request()->only(['next', 'q']), request()->route()->parameters(), ['locale' => $alternateLocale]));
    $languageLabel = $alternateLocale === 'en' ? 'English' : 'العربية';
@endphp
<nav class="navbar modern-navbar menu-main-navbar sticky-top">
    <div class="container">
        @unless ($isMenuPage)
            <a class="navbar-brand front-navbar-brand" href="{{ route('restaurant.home', $restaurant) }}">Food<span class="text-gold">Grids</span></a>
        @endunless

        <form class="menu-search" role="search" method="GET"
            action="{{ $branch ? route('restaurant.menu.index', [$restaurant, $branch]) : route('restaurant.branches', $restaurant) }}">
            <i class="lni lni-search" aria-hidden="true"></i>
            <input type="search" name="q" maxlength="160" dir="auto" autocomplete="off"
                value="{{ is_string(request('q')) ? request('q') : '' }}"
                aria-label="{{ __('Search dishes or categories') }}" placeholder="{{ __('Search dishes or categories') }}">
        </form>

        <div class="desktop-navbar-links d-none d-lg-block">
            <ul class="navbar-nav gap-2">
                <li>
                    <a class="nav-link"
                        @if ($isHomePage) aria-current="page" @endif
                        href="{{ route('restaurant.home', $restaurant) }}">
                            {{ trans('home') }}
                    </a>
                </li>
                @if ($branch && ! $isHomePage)
                <li>
                    <a class="nav-link"
                        @if ($isMenuPage) aria-current="page" @endif
                        href="{{ route('restaurant.menu.index', [$restaurant, $branch]) }}">
                            {{ trans('Menu') }}
                    </a>
                </li>
                    <li>
                        <a class="nav-link"
                            @if (request()->routeIs('restaurant.contact.index')) aria-current="page" @endif
                            href="{{ route('restaurant.contact.index', [$restaurant, $branch]) }}">{{ trans('contact') }}</a>
                    </li>
                @endif

                <li>
                    <a href="{{ $languageUrl }}" class="nav-link" lang="{{ $alternateLocale }}" hreflang="{{ $alternateLocale }}">
                        <i class="lni lni-world" aria-hidden="true"></i>
                        {{ $languageLabel }}
                    </a>
                </li>

                @guest
                    <li>
                        <a href="?dialog=LOGIN" class="btn btn-outline-dark btn-sm rounded-pill px-3 auth-btn">
                            {{ trans('Log in') }}
                        </a>
                    </li>
                    <li>
                        <a href="?dialog=REGISTER" class="btn btn-outline-dark btn-sm rounded-pill px-3 auth-btn">
                            {{ trans('Register') }}
                        </a>
                    </li>
                @endguest

                @auth
                    <li class="nav-item dropdown position-relative">
                        <a class="nav-link dropdown-toggle btn btn-outline-dark btn-sm rounded-pill px-3 d-flex align-items-center justify-content-center justify-content-lg-start gap-2 backend-user-dropdown"
                           href="#" id="userDropdown" role="button" aria-expanded="false">
                            <i class="lni lni-user fs-6"></i>
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3" id="userDropdownMenu" aria-labelledby="userDropdown">
                            <li>
                                <span class="dropdown-item-text text-muted small pb-2 border-bottom d-block">
                                    {{ auth()->user()->email }}
                                </span>
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger py-2 w-100 text-start align-items-center d-flex">
                                        <i class="lni lni-exit me-2"></i> {{ trans('Log Out') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>

        <div class="d-flex align-items-center gap-2 menu-navbar-actions">
            @if ($isMenuPage)
                <a class="menu-navbar-cart d-lg-none" href="{{ route('restaurant.home', $restaurant) }}"
                    aria-label="{{ __('home') }}">
                    <i class="lni lni-home" aria-hidden="true"></i>
                </a>
            @endif
             {{-- Cart --}}
                <a href="{{ $branch ? route('restaurant.cart.index', [$restaurant, $branch]) : route('restaurant.branches', [$restaurant, 'next' => 'cart']) }}"
                    class="menu-navbar-cart menu-navbar-cart-link"
                    aria-label="{{ __('cart') }}">
                    <i class="lni lni-cart" aria-hidden="true"></i>
                    <span id="cart-badge-nav">{{ $branch ? \App\Helpers\CartCounter::count($branch) : 0 }}</span>
                </a>

            {{-- Navbar Menu --}}
            <button class="navbar-toggler border-0 shadow-none p-0 d-lg-none"
                    type="button"
                    data-menu-drawer-trigger aria-haspopup="dialog"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                <i class="lni lni-menu fs-4" aria-hidden="true"></i>
            </button>
        </div>

        <dialog class="menu-navbar-drawer" id="navbarNav" aria-label="{{ __('Menu') }}">
            <form class="menu-navbar-drawer-header" method="dialog">
                <strong>{{ __('Menu') }}</strong>
                <button type="submit" autofocus aria-label="{{ __('Close') }}"><span aria-hidden="true"></span></button>
            </form>

        </dialog>
    </div>
</nav>

<main class="flex-grow-1">
    {{ $slot }}
</main>

{{-- بقت بتشيّك على كل الأخطاء مش email/password بس --}}
@guest
    <div class="auth-overlay"
        data-auth-overlay
        @if(old('_dialog') && $errors->any())
            data-auto-open="{{ old('_dialog') }}"
        @endif
        hidden
        role="presentation">
        <div class="auth-modal" role="dialog" aria-modal="true" aria-labelledby="authModalTitle">
            <h2 id="authModalTitle" class="visually-hidden">{{ trans('Authentication') }}</h2>
            <button class="auth-close" type="button" aria-label="{{ trans('Close') }}">&times;</button>
            <div class="auth-pane" data-auth-pane="LOGIN" hidden>@include('front.auth.login')</div>
            <div class="auth-pane" data-auth-pane="REGISTER" hidden>@include('front.auth.register')</div>
        </div>
    </div>
@endguest

<script>
    {
        const trigger = document.querySelector('[data-menu-drawer-trigger]');
        const drawer = document.getElementById(trigger.getAttribute('aria-controls'));
        const desktopLinks = document.querySelector('.desktop-navbar-links');
        const links = desktopLinks.querySelector('.navbar-nav');
        const desktop = window.matchMedia('(min-width: 992px)');
        const placeLinks = () => {
            if (drawer.open) drawer.close();
            (desktop.matches ? desktopLinks : drawer).append(links);
        };

        desktop.addEventListener('change', placeLinks);
        placeLinks();

        trigger.addEventListener('click', () => {
            drawer.showModal();
            trigger.setAttribute('aria-expanded', 'true');
        });
        drawer.addEventListener('close', () => trigger.setAttribute('aria-expanded', 'false'));
        drawer.addEventListener('click', event => {
            const bounds = drawer.getBoundingClientRect();
            const clickedBackdrop = event.target === drawer &&
                (event.clientX < bounds.left || event.clientX > bounds.right);
            if (clickedBackdrop || event.target.closest('.auth-btn, a[aria-current="page"]')) {
                drawer.close();
            }
        });
    }
</script>
@stack('scripts')
</body>
</html>
