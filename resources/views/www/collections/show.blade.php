@extends('www.layouts.app', [
    'title' => $collection->meta_title ?? $collection->name,
    'keywords' => $collection->meta_keywords,
    'description' => $collection->meta_description,
    'image' => $collection->getImage('image', 'x800'),
    'header' => true,
    'footer' => true,
])
@push('style')
    <style>
        .jbs-blocs p {
            font-size: 20px;
        }
    </style>
@endpush
@section('content')
    @include('www.layouts.booking')

    @include('www.products.sample')

    <section class="p-0">
        <div class="container">
            <div class="row h-100 gx-3 mt-3">
                <div class="col-lg-12 col-md-12">
                    <div class="jbs-blocs">
                        <div class="jbs-blocs-body">
                            <div class="jbs-content mb-4">
                                {!! $collection->description !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
@endpush
