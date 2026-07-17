@php
    $cartCount = isset($cart) ? $cart->count : cartCount();
    $wishlistCount = wishlistCount();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('www.layouts.head')

    @stack('style')
</head>

<body>
    @if (config('app.env') == 'production')
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PCR9WNWW" height="0" width="0"
                style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
    @endif

    <div id="main-wrapper">

        @includeWhen($header, 'www.layouts.header')

        @yield('content')

        @includeWhen($footer, 'www.layouts.footer')

    </div>

    @include('www.layouts.modals')
    @include('www.layouts.script')

    @stack('script')
</body>

</html>
