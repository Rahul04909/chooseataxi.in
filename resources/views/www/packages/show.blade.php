@extends('www.layouts.app', [
    'title' => $package->meta_title,
    'keywords' => $package->meta_keywords,
    'description' => $package->meta_description,
    'image' => $package->getImage('image', 'x800'),
    'header' => true,
    'footer' => $package->topIds->count() ? false : true,
])
@section('content')
    @include('www.layouts.booking')
    @include('www.products.container', [
        'conTitle' => $package->meta_title,
        'conRoute' => route('www.products.index'),
    ])
    <div class="container">
        <div class="row h-100 gx-3 mt-3">
            <div class="col-12 col-sm-12">
                <div class="jbs-blocs">
                    <div class="jbs-blocs-body">
                        <div class="jbs-content mb-4">
                            {!! $package->description !!}
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
    @if ($package->topIds->count())
        @include('www.layouts.footer', ['footerPackages' => $package->topIds])
    @endif
@endsection
@push('script')
@endpush
