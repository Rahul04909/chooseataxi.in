@extends('amp.layouts.app', [
    'title' => @$page->meta_title,
    'keywords' => @$page->keywords_description,
    'description' => @$page->meta_description,
    'image' => @$page->image,
    'header' => true,
    'footer' => true,
])
@section('content')
    @include('amp.layouts.hero', ['title' => @$page->name])
    <div class="container mb-5">
        <div class="row gy-4">
            @if ($collections->count())
                <section class="pt-5">
                    <div class="row">
                        @foreach ($collections as $key => $collection)
                            @if (in_array($key, [0, 1, 3]))
                                <div class="col-md-4">
                            @endif

                            @include('amp.collections.card', ['mb' => $key == 1 ? true : false])
                            @if (!in_array($key, [1]))
                    </div>
            @endif
            @endforeach
        @else
            <div class="col-6 col-md-4 h-100 mb-5">
                <div class="card card-span text-white">
                    <div class="d-flex flex-column-reverse mt-3">
                        <h6 class="h3 fw-normal">Sorry! collection not found.</h6>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    </div>

@endsection
