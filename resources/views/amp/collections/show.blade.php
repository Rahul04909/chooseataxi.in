@extends('amp.layouts.app', [
    'title' => $collection->meta_title ?? $collection->name,
    'keywords' => $collection->keywords_description,
    'description' => $collection->meta_description,
    'image' => $collection->image,
    'header' => true,
    'footer' => true,
])
@section('content')
    @include('amp.layouts.hero', ['title' => $collection->name, 'navCollections' => true])
    @include('amp.products.container', [
        'conTitle' => $collection->meta_title,
        'conRoute' => route('www.collections.show', $collection->slug),
        'collections' => $collections,
    ])
@endsection

@push('script')
    @stack('sub-script')
@endpush
