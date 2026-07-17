<div class="product text-center">
    <div class="position-relative mb-3">
        <div class="badge text-white bg-primary">
            Sale
        </div>
        <a class="d-block" href="{{ route('www.products.show', $product->slug) }}"><img
                class="img-fluid w-100 lazy product-img-placeholder" data-src="{{ $product->getImage('images', 'x400') }}"
                alt="{{ $product->getImageAlt('images', 2) ?? $product->name }}" /></a>
        <div class="product-overlay">
            <ul class="mb-0 list-inline">
                <li class="list-inline-item m-0 p-0">
                    <a class="btn btn-sm btn-outline-dark add-to-wishlist" data-id="{{ $product->id }}"
                        href=""><i class="fa{{ $product->wishlist_product_id ? 's' : 'r' }} fa-heart"></i></a>
                </li>
                <li class="list-inline-item m-0 p-0">
                    <a class="btn btn-sm btn-dark add-to-cart" href=""
                        data-id="{{ $product->id }}">{{ $product->cart_product_id ? 'Added to cart' : 'Add to cart' }}
                    </a>
                </li>
                <li class="list-inline-item me-0">
                    <a class="btn btn-sm btn-outline-dark" href="#product-view-{{ $product->id }}"
                        data-bs-toggle="modal"><i class="fas fa-expand"></i></a>
                </li>
            </ul>
        </div>
    </div>
    <h6>
        <a class="reset-anchor"
            href="{{ route('www.products.show', $product->slug) }}">{{ $product->name . $product->wishlist_product_id }}</a>
    </h6>
    <p class="small text-muted">{{ getPrice($product->price) }}</p>
</div>

<div class="modal fade" id="product-view-{{ $product->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content overflow-hidden border-0">
            <button class="btn-close p-4 position-absolute top-0 end-0 z-index-20 shadow-0" type="button"
                data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-body p-0">
                <div class="row align-items-stretch">
                    <div class="col-lg-6 p-lg-0">
                        @foreach ($product->getMedia('images') as $index => $image)
                            <a class="glightbox {{ !$index ? 'product-view d-block h-100 bg-cover bg-center' : 'd-none' }}"
                                @if (!$index) style="background: url({{ $image->getUrl() }});" @endif
                                href="{{ $image->getUrl() }}" data-gallery="gallery{{ $product->id }}"
                                data-glightbox="{{ $product->name }}"></a>
                        @endforeach
                    </div>
                    <div class="col-lg-6">
                        <div class="p-4 my-md-4">
                            <ul class="list-inline mb-2">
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
                            <h2 class="h4">
                                {{ $product->name }}
                            </h2>
                            <p class="text-muted">{{ getPrice($product->price) }}</p>
                            <p class="text-sm mb-4">
                                {{ $product->tag_line }}
                            </p>
                            <div class="row align-items-stretch mb-4 gx-0">
                                <div class="col-sm-7">
                                    <div class="border d-flex align-items-center justify-content-between py-1 px-3">
                                        <span class="small text-uppercase text-gray mr-4 no-select">Quantity</span>
                                        <div class="quantity">
                                            <button class="dec-btn p-0">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input class="form-control border-0 shadow-0 p-0" type="text"
                                                value="{{ $product->cart_quantity ? $product->cart_quantity : 1 }}" />
                                            <button class="inc-btn p-0">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-5">
                                    <a class="btn btn-dark btn-sm w-100 h-100 d-flex align-items-center justify-content-center px-0 add-to-cart"
                                        href=""
                                        data-id="{{ $product->id }}">{{ $product->cart_product_id ? 'Added to cart' : 'Add to cart' }}</a>
                                </div>
                            </div>
                            <a class="btn btn-link text-dark text-decoration-none p-0 add-to-wishlist wishlist{{ $product->id }}"
                                href="" data-id="{{ $product->id }}"><i
                                    class="fa{{ $product->wishlist_product_id ? 's' : 'r' }} fa-heart me-2"></i><span>{{ $product->wishlist_product_id ? 'Added to wish list' : 'Add to wish list' }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
