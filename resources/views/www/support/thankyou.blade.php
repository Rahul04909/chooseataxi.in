@extends('www.layouts.app', [
    'title' => @$page->meta_title,
    'keywords' => @$page->meta_keywords,
    'description' => @$page->meta_description,
    'image' => $page?$page->getImage('image', 'x400'):'',
    'header' => true,
    'footer' => true,
])
@push('style')
    <style>
        #lead-form {
            display: none;
        }
    </style>
@endpush
@section('content')
    <div class="container">
        <div class="row gy-5 justify-content-center my-5">
            <div class="col-12 col-md-8 col-lg-5  text-center">
                <h5 class="text-danger">Thankyou for contact us</h5>
                <h2>Our team will connect soon...</h2>
            </div>
            <div class="col-12 text-center">
                <a class="btn btn-primary rounded-pill py-3 px-5" href="{{ route('www.home') }}">Go Back To Home</a>

            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        setTimeout(function() {
            window.location.href =
                "{{ route('www.home') }}";
        }, 5000);
    </script>
@endpush
