<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('admin.layouts.head')

    @stack('style')
</head>

<body>
    <div class="page-wrapper">
        @isset($header)
            @include('admin.layouts.header')
        @endisset

        @isset($aside)
            @include('admin.layouts.aside')
        @endisset

        @yield('content')

        @isset($footer)
            @include('admin.layouts.footer')
        @endisset

    </div>
    @include('admin.layouts.script')

    @stack('script')
</body>

</html>
