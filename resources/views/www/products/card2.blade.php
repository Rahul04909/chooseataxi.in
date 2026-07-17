<div class="col-12">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 border">
        <div class="row justify-content-center align-items-center">
            <div class="col-12 col-sm-3 position-relative">
                <img src="{{ $product->getImage('images', 'x400') }}" class="img-fluid rounded-2 "
                    alt="{{ $product->name }}">
            </div>
            <div class="col-12 col-sm-6">
                <div class="py-3 px-2 px-sm-0">
                    <h6>{{ $product->name }}</h6>
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            Including Distance: <span class="text-success fw-bold ms-2">250
                                KMs</span>
                        </div>
                        <div class="col-12 col-sm-6">
                            Extra price/ KM: <span class="text-success fw-bold ms-2">Rs.
                                {{ $extra }}</span>
                        </div>
                        <div class="col-12 col-sm-6">
                            Toll: <span class="text-success fw-bold ms-2">Included</span>
                        </div>
                        <div class="col-12 col-sm-6">
                            Tax: <span class="text-success fw-bold ms-2">Included</span>
                        </div>
                        <div class="col-12 col-sm-6">
                            Driver allowance: <span class="text-success fw-bold ms-2">Included</span>
                        </div>
                        <div class="col-12 col-sm-6">Night charges: <span
                                class="text-success fw-bold ms-2">Included</span>
                        </div>
                        <div class="col-12 col-sm-6">Parking: <span class="text-success fw-bold ms-2">Included</span>
                        </div>
                        <div class="col-12 col-sm-6">Seats: <span
                                class="text-success fw-bold ms-2">{{ $product->total_seats }}</span>
                        </div>
                        @empty(!$product->cancellation)
                            <div class="col-12"> <span class="text-success"><i class="fas fa-bolt"></i>
                                    {{ $product->cancellation }}</span>
                            </div>
                        @endempty
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-3">
                <p class="text-center"><span class="text-primary me-1  text-decoration-line-through">Rs.
                        {{ round($fare + ($fare * 10) / 100) }}
                    </span>
                    <span class="text-primary me-1 fs-3 fw-bold">Rs. {{ $fare }}</span>
                    <span class="badge bg-success">10%
                        Off</span>
                </p>
                <p><a href="#booking-form" class="btn btn-danger w-100 book-now">Book
                        Now @ Rs. {{ $fare }}</a></p>
                @empty(!strip_tags($product->description))
                    <p class="text-center"><a href="" data-bs-toggle="modal"
                            data-bs-target="#terms-and-conditons{{ $product->id }}">Terms
                            & Conditons</a></p>
                    <div class="modal fade" id="terms-and-conditons{{ $product->id }}" tabindex="-1"
                        aria-labelledby="terms-and-conditons-label" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="terms-and-conditons-label">Terms &
                                        Conditons</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    {!! $product->description !!}
                                </div>
                            </div>
                        </div>
                    </div>
                @endempty

            </div>
        </div>
    </div>

</div>
