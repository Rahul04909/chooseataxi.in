@php
    use App\Models\Collection;
    $user = auth()->user();
    $collections = Collection::where(['status' => 'Active'])
        ->orderBy('position', 'asc')
        // ->limit(30)
        ->get();

@endphp
<style>
    .at-my-account {
        width: 50px;
        height: 50px;
        line-height: 51px;
        padding: 0;
        font-size: 24px;
        border: none;
        background-color: var(--theme-color);
        color: #fff;
        display: inline-block;
        border-radius: 0;
        position: absolute;
        right: 87px;
        margin-top: -70px;
        border-radius: 50%;
    }
    
    /* Logout button styles */
    .as-mobile-menu .logout-link {
        color: #dc3545 !important;
        font-weight: 600;
        cursor: pointer;
        padding: 10px 15px;
        font-size: inherit;
        font-family: inherit;
    }
    
    .as-mobile-menu .logout-link:hover {
        color: #fff !important;
        background-color: #dc3545;
    }
    
    .as-mobile-menu form {
        display: block;
        width: 100%;
    }
    
    .header-button .dropdown-toggle::after {
        margin-left: 8px;
    }
    
    .header-button .dropdown-menu {
        min-width: 180px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        margin-top: 8px;
    }
    
    .header-button .dropdown-item {
        font-size: 14px;
        transition: all 0.2s ease;
    }
    
    .header-button .dropdown-item:hover {
        background-color: #f3f4f6;
    }
    
    .header-button .dropdown-item.text-danger:hover {
        background-color: #fef2f2;
    }
</style>

<div class="as-menu-wrapper">
    <div class="as-menu-area text-center">

        <button class="as-menu-toggle">
            <i class="fal fa-times"></i>
        </button>
        <div class="mobile-logo">
            <a href="{{ route('www.home') }}"><img src="{{ config('company.app.logo') }}" alt="Choose A Taxi" /></a>
        </div>
        <div class="as-mobile-menu">
            <ul>
                <li>
                    <a href="{{ route('www.home') }}">Home</a>
                </li>
                <li><a href="{{ route('www.static.about-us') }}">About Us</a></li>
                @if ($collections->count())
                    <li class="menu-item-has-children">
                        <a href="#">Services</a>
                        <ul class="sub-menu">
                            @foreach ($collections as $collection)
                                <li>
                                    <a
                                        href="{{ route('www.collections.show', $collection->slug) }}">{{ $collection->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endif
                <li>
                    <a href="{{ route('www.packages.index') }}">Our Destinations</a>
                </li>
                <li><a href="{{ route('www.support.contact-us') }}">Contact Us</a></li>
                <li> <a href="{{ route('www.dashboard') }}"
                        {!! !auth()->check() ? ' data-bs-toggle="modal" data-bs-target="#login-with-otp"' : '' !!}>{{ auth()->check() ? 'Hi, ' . auth()->user()->first_name : 'My Account' }}</a>
                </li>
                @auth
                <li>
                    <form action="{{ route('www.logout') }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to logout?')">
                        @csrf
                        <button type="submit" class="logout-link border-0 bg-transparent w-100 text-start">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </button>
                    </form>
                </li>
                @endauth
                @guest
                <li>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#login-with-otp">
                        <i class="fas fa-sign-in-alt me-1"></i> Login
                    </a>
                </li>
                @endguest

            </ul>
        </div>
    </div>
</div>
<div class="popup-search-box d-none d-lg-block">
    <button class="searchClose"><i class="fal fa-times"></i></button>
    <form action="#">
        <input type="text" placeholder="What are you looking for" />
        <button type="submit"><i class="fal fa-search"></i></button>
    </form>
</div>

<div class="sidemenu-wrapper d-none d-lg-block">
    <div class="sidemenu-content bg-title">
        <button class="closeButton sideMenuCls">
            <i class="far fa-times"></i>
        </button>
        <div class="widget footer-widget">
            <h3 class="widget_title">About Choose A Taxi</h3>
            <div class="as-widget-about">
                <p class="footer-text"></p>
                <p>
                    "Choose A Taxi" stands out as a premier
                    transportation service committed to providing an
                    unparalleled travel experience. Boasting a diverse
                    fleet of meticulously maintained vehicles, the
                    service caters to various preferences, from sleek
                    sedans to spacious SUVs. What truly sets "Choose A
                    Taxi" apart is its team of professional chauffeurs.
                    Beyond their driving expertise, these individuals
                    are trained to prioritize customer service, ensuring
                    a warm greeting and a helpful attitude throughout
                    your
                </p>
                <a href="{{ route('www.support.contact-us') }}" class="as-btn style3 style-skew">
                    <span class="btn-text">Contact Us</span>
                </a>
            </div>
        </div>
    </div>
</div>

<header class="as-header header-layout6 shadow-sm">
    <div class="header-top">
        <div class="container">
            <div class="row justify-content-center justify-content-md-between align-items-center gy-2">
                <div class="col-md-5 d-none d-md-block">
                    <div class="header-links">
                        <p class="text-white">
                            <marquee>
                                <b>Taxi Booking Platform for all over
                                    india!</b>
                            </marquee>
                        </p>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="header-social">
                        <span class="social-title">Follow Us:</span>
                        <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="menu-top">
            <div class="row align-items-center justify-content-between">
                <div class="col-sm-auto">
                    <div class="header-logo">
                        <a href="{{ route('www.home') }}"><img src="{{ config('company.app.logo') }}"
                                alt="Choose A Taxi" /></a>
                    </div>
                </div>
                <div class="col-auto ms-auto d-block d-lg-none">
                    <a class="at-my-account" href="{{ route('www.dashboard') }}" {!! !auth()->check() ? ' data-bs-toggle="modal" data-bs-target="#login-with-otp"' : '' !!}><i
                            class="bi bi-person" style="padding-left: 11px;"></i></a>
                    <button class="as-menu-toggle d-inline-block d-lg-none">
                        <i class="far fa-bars"></i>
                    </button>
                </div>
                <div class="col-auto ms-auto d-none d-lg-block">
                    <div class="info-card-wrap">
                        <div class="info-card">
                            <div class="info-card_icon">
                                <i class="fal fa-envelope"></i>
                            </div>
                            <div class="info-card_content">
                                <p class="info-card_text">
                                    Email Adress:
                                </p>
                                <a href="mailto:info@chooseataxi.in" class="info-card_link">info@chooseataxi.in</a>
                            </div>
                        </div>
                        <div class="info-card">
                            <div class="info-card_icon">
                                <i class="fal fa-phone"></i>
                            </div>
                            <div class="info-card_content">
                                <p class="info-card_text">
                                    Phone Number:
                                </p>
                                <a href="tel:8058602516" class="info-card_link">8058602516</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-auto ml-20 d-none d-sm-block">
                    <div class="header-button">
                        @auth
                        <div class="dropdown">
                            <a href="#" class="as-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user me-1"></i> Hi, {{ auth()->user()->first_name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('www.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2 text-primary"></i> Dashboard
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('www.logout') }}" method="POST" class="m-0" onsubmit="return confirm('Are you sure you want to logout?')">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                        @else
                        <a href="#" data-bs-toggle="modal" data-bs-target="#login-with-otp" class="as-btn">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- <div class="sticky-wrapper">
        <div class="sticky-active">
            <div class="menu-area">
                <div class="container">
                    <div class="row justify-content-between align-items-center">
                        <div class="col-auto">
                            <nav class="main-menu d-none d-lg-block">
                                <ul>
                                    <li>
                                        <a href="{{ route('www.home') }}">Home</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('www.static.about-us') }}">About Us</a>
                                    </li>
                                    <li class="menu-item-has-children">
                                        <a href="services.html">Services</a>
                                        <ul class="sub-menu">
                                            <li>
                                                <a href="service/city-rental.html">City Rental</a>
                                            </li>
                                            <li>
                                                <a href="service/oneway-taxi.html">OneWay Taxi</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="{{ route('www.packages.index') }}">oOur Destinations</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('www.support.contact-us') }}">Contact Us</a>
                                    </li>
                                </ul>
                            </nav>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div> --}}
</header>
