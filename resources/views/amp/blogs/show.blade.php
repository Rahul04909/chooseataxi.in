@extends('amp.layouts.app', [
    'title' => $blog->meta_title,
    'keywords' => $blog->keywords_description,
    'description' => $blog->meta_description,
    'image' => $blog->image,
    'header' => true,
    'footer' => true,
])
@section('content')
    @include('amp.layouts.hero', ['title' => $blog->name])
    <section class="p-0">
        <div class="container">
            <div class="row align-items-center mt-3">
                <div class="col-md-12 text-center order-3 mt-4 mt-md-0 order-md-2">
                    <h5 class="fs-3 m-0 ls-3 text-uppercase">{{ $blog->name }} </h5>
                </div>
            </div>
            <div class="row h-100 gx-3 mt-3">
                <div class="col-12 col-sm-12">
                    <img class="img-fluid" src="{{ $blog->image }}" alt="{{ $blog->name }}" />
                    <hr>
                    <div>
                        {!! $blog->description !!}
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
