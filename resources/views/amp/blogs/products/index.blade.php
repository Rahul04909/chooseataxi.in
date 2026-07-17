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
    @include('amp.products.container', [
        'conTitle' => @$page->meta_title,
        'conRoute' => route('www.products.index'),
    ])
@endsection

@push('script')
    @stack('sub-script')
@endpush
