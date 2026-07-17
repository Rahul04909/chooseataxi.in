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
            <div class="row">
                <div class="col-12 mt-5 ls-3 text-uppercase">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item fs--1"><a href="{{ route('www.home') }}">Home</a></li>
                            <li class="breadcrumb-item fs--1 active" aria-current="page">Blog details</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="row align-items-center mt-3">

                <div class="col-md-12 text-center order-3 mt-4 mt-md-0 order-md-2">

                    <h5 class="fs-3 m-0 ls-3 text-uppercase">Blog details </h5>
                </div>

            </div>
            <div class="row h-100 gx-3 mt-3">
                <div class="col-12">
                    <p>
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
                        industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type
                        and scrambled it to make a type specimen book. It has survived not only five centuries, but also the
                        leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s
                        with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop
                        publishing software like Aldus PageMaker including versions of Lorem Ipsum.
                    </p>
                </div>


            </div>

        </div>
    </section>
@endsection
