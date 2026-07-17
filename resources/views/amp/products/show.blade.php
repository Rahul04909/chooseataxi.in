@php
    $description = '[' . $product->mrp . ' - Rs. ' . $product->price . '] ' . ($product->meta_description ?? strip_tags($product->description));
@endphp
@extends('amp.layouts.app', [
    'title' => $product->meta_title ?? $product->name,
    'keywords' => $product->meta_keywords,
    'description' => '',
    'image' => $product->image,
    'header' => true,
    'footer' => true,
])
@section('content')
    {{-- @include('amp.layouts.hero', ['title' => $product->name]) --}}
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('www.home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('www.products.index') }}">Products</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                        </ol>
                    </nav>
                    <!-- PRODUCT SLIDER-->
                    <div class="row m-sm-0">
                        <div class="col-sm-2 p-sm-0 order-2 order-sm-1 mt-2 mt-sm-0 px-xl-2">
                            <div class="swiper product-slider-thumbs">
                                <div class="swiper-wrapper">
                                    @foreach ($product->getMedia('images') as $index => $image)
                                        <div class="swiper-slide h-auto swiper-thumb-item mb-3">
                                            <img class="w-100" src="{{ $image->getUrl() }}" alt="{{ $product->name }}" />
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-10 order-1 order-sm-2">
                            <div class="swiper product-slider">
                                <div class="swiper-wrapper">
                                    @foreach ($product->getMedia('images') as $index => $image)
                                        <div class="swiper-slide h-auto">
                                            <a class="glightbox product-view" href="{{ $image->getUrl() }}"
                                                data-gallery="gallery{{ $product->id }}"
                                                data-glightbox="{{ $product->name }}"><img class="img-fluid"
                                                    src="{{ $image->getUrl() }}" alt="{{ $product->name }}" /></a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- PRODUCT DETAILS-->
                <div class="col-lg-6">
                    <ul class="list-inline mb-2 text-sm">
                        <li class="list-inline-item m-0">
                            <i class="fas fa-star small text-warning"></i>
                        </li>
                        <li class="list-inline-item m-0 1">
                            <i class="fas fa-star small text-warning"></i>
                        </li>
                        <li class="list-inline-item m-0 2">
                            <i class="fas fa-star small text-warning"></i>
                        </li>
                        <li class="list-inline-item m-0 3">
                            <i class="fas fa-star small text-warning"></i>
                        </li>
                        <li class="list-inline-item m-0 4">
                            <i class="fas fa-star small text-warning"></i>
                        </li>
                    </ul>
                    <h1>{{ $product->name }}</h1>
                    <p class="text-muted lead">{{ getPrice($product->price) }}</p>
                    <p class="text-sm mb-4">
                        {{ $product->tag_line }}
                    </p>
                    <div class="row align-items-stretch mb-4">
                        <div class="col-sm-5 pr-sm-0">
                            <div
                                class="border d-flex align-items-center justify-content-between py-1 px-3 bg-white border-white">
                                <span class="small text-uppercase text-gray mr-4 no-select">Quantity</span>
                                <div class="quantity">
                                    <button class="dec-btn p-0">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input class="form-control border-0 shadow-0 p-0" type="text" value="1" />
                                    <button class="inc-btn p-0">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 pl-sm-0">
                            <a class="btn btn-dark btn-sm btn-block h-100 d-flex align-items-center justify-content-center px-0 add-to-cart"
                                href="" data-id="{{ $product->id }}">Add to cart</a>
                        </div>
                    </div>
                    <a class="text-dark p-0 mb-4 d-inline-block add-to-wishlist" href=""
                        data-id="{{ $product->id }}"><i class="far fa-heart me-2"></i>Add to wish
                        list</a><br />
                    <ul class="list-unstyled small d-inline-block">
                        <li class="px-3 py-2 mb-1 bg-white">
                            <strong class="text-uppercase">SKU:</strong><span
                                class="ms-2 text-muted">{{ $product->sku }}</span>
                        </li>
                        <li class="px-3 py-2 mb-1 bg-white text-muted">
                            <strong class="text-uppercase text-dark">Category:</strong><a class="reset-anchor ms-2"
                                href="#!">Demo Products</a>
                        </li>
                        <li class="px-3 py-2 mb-1 bg-white text-muted">
                            <strong class="text-uppercase text-dark">Tags:</strong><a class="reset-anchor ms-2"
                                href="#!">Innovation</a>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- DETAILS TABS-->
            <ul class="nav nav-tabs border-0" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link text-uppercase active" id="description-tab" data-bs-toggle="tab" href="#description"
                        role="tab" aria-controls="description" aria-selected="true">Description</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-uppercase" id="reviews-tab" data-bs-toggle="tab" href="#reviews" role="tab"
                        aria-controls="reviews" aria-selected="false">Reviews</a>
                </li>
            </ul>
            <div class="tab-content mb-5" id="myTabContent">
                <div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">
                    <div class="p-4 p-lg-5 bg-white">
                        <h6 class="text-uppercase">
                            Product description
                        </h6>
                        <p class="text-muted text-sm mb-0">
                            {!! $product->description !!}
                        </p>
                    </div>
                </div>
                <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                    <div class="p-4 p-lg-5 bg-white">
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="d-flex mb-3">
                                    <div class="flex-shrink-0">
                                        <img class="rounded-circle" src="{{ asset('www') }}/img/customer-1.png"
                                            alt="" width="50" />
                                    </div>
                                    <div class="ms-3 flex-shrink-1">
                                        <h6 class="mb-0 text-uppercase">
                                            Jason Doe
                                        </h6>
                                        <p class="small text-muted mb-0 text-uppercase">
                                            20 May 2020
                                        </p>
                                        <ul class="list-inline mb-1 text-xs">
                                            <li class="list-inline-item m-0">
                                                <i class="fas fa-star text-warning"></i>
                                            </li>
                                            <li class="list-inline-item m-0">
                                                <i class="fas fa-star text-warning"></i>
                                            </li>
                                            <li class="list-inline-item m-0">
                                                <i class="fas fa-star text-warning"></i>
                                            </li>
                                            <li class="list-inline-item m-0">
                                                <i class="fas fa-star text-warning"></i>
                                            </li>
                                            <li class="list-inline-item m-0">
                                                <i class="fas fa-star-half-alt text-warning"></i>
                                            </li>
                                        </ul>
                                        <p class="text-sm mb-0 text-muted">
                                            Lorem ipsum dolor sit amet,
                                            consectetur adipisicing
                                            elit, sed do eiusmod tempor
                                            incididunt ut labore et
                                            dolore magna aliqua.
                                        </p>
                                    </div>
                                </div>
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <img class="rounded-circle" src="{{ asset('www') }}/img/customer-2.png"
                                            alt="" width="50" />
                                    </div>
                                    <div class="ms-3 flex-shrink-1">
                                        <h6 class="mb-0 text-uppercase">
                                            Jane Doe
                                        </h6>
                                        <p class="small text-muted mb-0 text-uppercase">
                                            20 May 2020
                                        </p>
                                        <ul class="list-inline mb-1 text-xs">
                                            <li class="list-inline-item m-0">
                                                <i class="fas fa-star text-warning"></i>
                                            </li>
                                            <li class="list-inline-item m-0">
                                                <i class="fas fa-star text-warning"></i>
                                            </li>
                                            <li class="list-inline-item m-0">
                                                <i class="fas fa-star text-warning"></i>
                                            </li>
                                            <li class="list-inline-item m-0">
                                                <i class="fas fa-star text-warning"></i>
                                            </li>
                                            <li class="list-inline-item m-0">
                                                <i class="fas fa-star-half-alt text-warning"></i>
                                            </li>
                                        </ul>
                                        <p class="text-sm mb-0 text-muted">
                                            Lorem ipsum dolor sit amet,
                                            consectetur adipisicing
                                            elit, sed do eiusmod tempor
                                            incididunt ut labore et
                                            dolore magna aliqua.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- RELATED PRODUCTS-->
            @if ($products->count())
                <h2 class="h5 text-uppercase mb-4">Related products</h2>
                <div class="row">
                    @foreach ($products as $pro)
                        <div class="col-lg-3 col-sm-6">
                            @include('amp.products.card', ['product' => $pro])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sticky-js/1.3.0/sticky.min.js"></script>
    <script>
        // $(".add-to-cart").sticky({topSpacing:50});
        $("#ajax-form").validate({
            rules: {
                name: {
                    required: true,
                },
                email: {
                    required: true,
                    email: true,
                },
                phone: {
                    required: true,
                },
                subject: {
                    required: true,
                },
            },
            messages: {
                name: "Please enter your name",
                email: {
                    required: "Please enter email id",
                    email: "Please enter valid email id",
                },
                phone: "Please enter phone number",
                subject: "Please enter subject",
            },
            errorPlacement: function(error, element) {
                var placement = $(element).data('error');
                if (placement) {
                    $(placement).html(error)
                } else {
                    error.insertAfter(element);
                }
            },
            submitHandler: function(form) {

                $(this).find('[type=submit]').attr('disabled', '');

                let formdata = new FormData(form);
                formdata.append("source_url", '{{ Request::url() }}');
                formdata.append("type", 'Product');
                formdata.append("product_id", '{{ $product->id }}');

                $.ajax({
                    url: "{{ route('www.support.contact-us') }}",
                    type: 'POST',
                    data: formdata,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $(ajaxMessage).html(
                            '<div class="alert alert-info"><i class="fa fa-refresh fa-spin"></i> Please wait... </div>'
                        );
                    },
                    success: function(res) {
                        $(form)[0].reset();
                        setTimeout(function() {
                            window.location.href =
                                "{{ route('www.support.thankyou') }}";
                        }, 1000);
                    },
                    complete: function() {
                        $(this).find('[type=submit]').removeAttr('disabled');
                        setTimeout(function() {
                            $(ajaxMessage).html('');
                        }, 20000);
                    },
                    error: function(data) {
                        let response = JSON.parse(data.responseText);
                        if (data.status === 422) {
                            let errorString = '<ul class="ps-3 m-0">';
                            $.each(response.errors, function(key, value) {
                                errorString += '<li>' + value + '</li>';
                            });
                            errorString += '</ul>';
                            response = errorString;
                        } else {
                            response = response.message;
                        }

                        $(ajaxMessage).html('<div class="alert alert-danger">' + response +
                            '</div>');
                    }
                });
                return false;
            }
        });
    </script>
@endpush
