@extends('www.layouts.app', [
    'title' => $blog->meta_title,
    'keywords' => $blog->meta_keywords,
    'description' => $blog->meta_description,
    'image' => $blog->getImage('images', 'x800'),
    'header' => true,
    'footer' => true,
])
@section('content')
    @include('www.layouts.hero', ['title' => $blog->name])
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
                    <div class="jbs-blocs">
                        <div class="jbs-blocs-body">
                            <div class="jbs-content mb-4">
                                {!! $blog->description !!}
                            </div>
                        </div>
                        @include('www.layouts.social')
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
@push('script')
@endpush
