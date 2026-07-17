@php
    $cartCount = isset($cart) ? $cart->count : cartCount();
    $wishlistCount = wishlistCount();
@endphp
<!DOCTYPE html>
<html ⚡="" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('amp.layouts.head')

    @stack('style')
</head>

<body>
    <div class="page-holder">

        @includeWhen($header, 'amp.layouts.header')

        @yield('content')

        @includeWhen($footer, 'amp.layouts.footer')

    </div>

    @stack('script')
</body>

</html>
