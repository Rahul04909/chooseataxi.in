@extends('www.layouts.app', [
    'title' => '404 Error',
    'keywords' => '',
    'description' => '',
    'image' => '',
    'header' => true,
    'footer' => true,
])

@section('content')
    <div class="container-xxl wow fadeInUp py-5" data-wow-delay="0.1s">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <img src="{{ asset('www') }}/mascot/error.png" alt="" class="img-fluid w-50 mx-auto">
                    {{-- <h1 class="display-1">404</h1> --}}
                    <h1 class="heading">Page Not Found</h1>
                    <p class="mb-4">We’re sorry, the page you have looked for does not exist in our website! Maybe go to
                        our home page or try to use a search?</p>
                    <a class="btn btn-primary rounded-3" href="{{ route('www.home') }}">Go Back To Home</a>
                </div>
            </div>
        </div>
    </div>
    <!-- 404 End -->
@endsection
