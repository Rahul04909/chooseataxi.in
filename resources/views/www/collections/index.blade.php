@extends('www.layouts.app', [
    'title' => @$page->meta_title,
    'keywords' => @$page->meta_keywords,
    'description' => @$page->meta_description,
    'image' => $page? @$page->getImage('image', 'x800') : '',
    'header' => true,
    'footer' => true,
])
@section('content')
    @include('www.layouts.hero', ['title' => @$page->name])

    <div class="container">
        <section class="py-2">
            <div class="container p-0">
                <div class="row">
                    @empty(!strip_tags(@$page->description))
                        <div class="col-12 col-sm-12">
                            <div>
                                {!! @$page->description !!}
                            </div>
                        </div>
                    @endempty
                    @if ($collections->count())
                        <div class="col-lg-12 order-1 order-lg-2 mb-5 mb-lg-0">
                            <div class="row gy-3" id="ajax-data">
                                @include('www.collections.pagination')
                            </div>
                        </div>
                    @else
                        <div class="col-lg-12 order-1 order-lg-2 mb-5 mb-lg-0">
                            <div class="container text-center">
                                <div class="row justify-content-center">
                                    <div class="col-lg-6">
                                        <i class="bi bi-exclamation-triangle display-1 text-primary"></i>
                                        <h1 class="display-1">Sorry!</h1>
                                        <h1 class="mb-4">Service not found</h1>
                                        <p class="mb-4">We’re sorry, There is no service for ordering! Maybe go
                                            to
                                            our home page or try to use a search?</p>
                                        <form action="{{ route('www.collections.index') }}"
                                            class="narrow-w form-search d-flex align-items-stretch mb-3" data-aos="fade-up"
                                            data-aos-delay="200" method="get">
                                            <input type="text" name="s" class="form-control px-4"
                                                placeholder="Service..." />
                                            <button type="submit" class="btn btn-dark">
                                                Search
                                            </button>
                                        </form>
                                        <a class="btn btn-dark rounded-pill py-3 px-5" href="{{ route('www.home') }}">Go
                                            Back
                                            To
                                            Home</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </div>
@endsection

@push('script')
@endpush
