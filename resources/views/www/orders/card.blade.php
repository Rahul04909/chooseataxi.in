    <div class="row g-3 border">
        <div class="col-12">
            <div class="border-start border-5 border-primary ps-4">
                <h5 class="text-body mb-2">Order No: {{ $order->order_no }}
                    @isset($view)
                        <a href="{{ route('www.orders.show', $order->order_no) }}"
                            class="ms-3 btn btn-sm btn-warning float-end">View
                            order details</a>
                    @endisset
                    <span class="btn btn-sm btn-danger float-end">{{ $order->status }}</span>
                </h5>
            </div>
        </div>
        <div class="col-12">
            <div class="border-start border-5 border-primary ps-4">
                <h3 class="text-body h3  mb-2">Trip: {{ $order->type }}
                </h3>
            </div>
            <div class="row gy-2" id="trip-timing">
                <div class="col-12">
                    <span class="badge bg-danger"><i class="bi bi-taxi-front"></i> Pickup:</span> <span>
                        <b>{{ $order->pickup }}</b>
                    </span>
                </div>
                @if (in_array($order->type, ['One Way Trip', 'Round Trip', 'Airport Transfer']))
                    @foreach ($order->drop as $drop)
                        <div class="col-12">
                            <span class="badge bg-{{ $loop->last ? 'success' : 'warning' }}"><i
                                    class="bi bi-pin-map"></i>
                                {{ $loop->last ? 'Drop' : 'Stop' }}:</span>
                            <span>
                                <b>{{ $drop->drop }}</b>
                            </span>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <span class="badge bg-success"><i class="bi bi-pin-map"></i> City:</span> <span>
                            <b>{{ $order->city . ' (' . $order->package . ')' }}</b>
                        </span>
                    </div>
                @endif
                <div class="col-12">
                    <span class="badge bg-danger"><i class="bi bi-pin-map"></i> Start date:</span> <span>
                        <b>{{ $order->start_time->format('h:i A') . ' @ ' . $order->start_date->format('j M, Y') }}</b>
                    </span>
                </div>
                @if (in_array($order->type, ['Local / Rental Trip', 'Round Trip']))
                    <div class="col-12">
                        <span class="badge bg-danger"><i class="bi bi-pin-map"></i> End date:</span> <span>
                            <b>{{ $order->end_time->format('h:i A') . ' @ ' . $order->end_date->format('j M, Y') }}</b>
                        </span>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-12 ">
            <div class="row justify-content-center align-items-center">
                <div class="col-12 col-sm-3 position-relative">
                    <img {{ !@$lazy ? '' : 'data-' }}src="{{ $order->image }}"
                        class="img-fluid rounded-2 {{ !@$lazy ? '' : 'lazy product-img-placeholder' }}"
                        alt="{{ $order->name }}">
                </div>
                <div class="col-12 col-sm-9">
                    <div class="py-3 px-2 px-sm-0">
                        <h4>{{ $order->product_name }} </h4>
                        <div class="row">
                            <div class="col-12 col-sm-6">
                                Including Distance: <span class="text-success fw-bold ms-2">{{ $order->distance }}
                                    KMs</span>
                            </div>
                            <div class="col-12 col-sm-6">
                                Extra price/ KM: <span class="text-success fw-bold ms-2">
                                    {{ getAmount($order->extra_per_km) }}</span>
                            </div>
                            <div class="col-12 col-sm-6">
                                Toll: <span class="text-success fw-bold ms-2">{{ $order->toll }}</span>
                            </div>
                            <div class="col-12 col-sm-6">
                                Tax: <span class="text-success fw-bold ms-2">{{ $order->tax }}</span>
                            </div>
                            <div class="col-12 col-sm-6">
                                Driver allowance: <span
                                    class="text-success fw-bold ms-2">{{ $order->driver_allowance }}</span>
                            </div>
                            <div class="col-12 col-sm-6">Night charges: <span
                                    class="text-success fw-bold ms-2">{{ $order->night_charges }}</span>
                            </div>
                            <div class="col-12 col-sm-6">Parking: <span
                                    class="text-success fw-bold ms-2">{{ $order->parking }}</span>
                            </div>
                            <div class="col-12 col-sm-6">Seats: <span
                                    class="text-success fw-bold ms-2">{{ $order->total_seats }}</span>
                            </div>
                            @empty(!$order->cancellation)
                                <div class="col-12"> <span class="text-success"><i class="fas fa-bolt"></i>
                                        {{ $order->cancellation }}</span>
                                </div>
                            @endempty
                            @empty(!strip_tags($order->description))
                                <div class="col-12">
                                    <p class="text-center">
                                        <a href="" data-bs-toggle="modal"
                                            data-bs-target="#terms-and-conditons{{ $order->id }}">Terms
                                            & Conditons</a>
                                    </p>
                                </div>
                            @endempty
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @isset($details)
            <div class="col-12">
                <div class="card border-0 rounded-0 bg-light p-lg-4">
                    <h5 class="text-uppercase mb-4">Payment SUMMARY <span
                            class="badge bg-success float-end">{{ @$order->customer_billing->payment_mode }}</span></h5>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="d-flex align-items-center justify-content-between"><strong
                                    class="text-uppercase small font-weight-bold">Subtotal</strong><span
                                    class="text-muted small">{{ getAmount(@$order->customer_billing->subtotal) }}</span>
                            </li>
                            @if (@$order->customer_billing->paid_amount)
                                <li class="my-3"></li>
                                <li class="d-flex align-items-center justify-content-between"><strong
                                        class="text-uppercase small font-weight-bold">Paid Amount
                                        ({{ @$order->customer_billing->payment_mode }})</strong><span
                                        class="text-muted small">{{ getAmount(@$order->customer_billing->paid_amount) }}</span>
                                </li>
                            @endif

                            @empty(!@$order->customer_billing->discount)
                                <li class="my-3"></li>
                                <li class="d-flex align-items-center justify-content-between"><strong
                                        class="text-uppercase small font-weight-bold">Discount</strong><span
                                        class="text-success small">-
                                        {{ getAmount(@$order->customer_billing->discount) }}</span>

                                </li>
                            @endempty

                            @empty(!@$order->customer_billing->coupon_discount)
                                <li class="my-3"></li>
                                <li class="d-flex align-items-center justify-content-between"><strong
                                        class="text-uppercase small font-weight-bold">Coupon Discount</strong><span
                                        class="text-success small">-
                                        {{ getAmount(@$order->customer_billing->coupon_discount) }}</span>

                                </li>
                            @endempty
                            @empty(!@$order->customer_billing->gst_charge)
                                <li class="my-3"></li>
                                <li class="d-flex align-items-center justify-content-between mb-4"><strong
                                        class="text-uppercase small font-weight-bold">GST
                                        ({{ @$order->customer_billing->gst_charge }}%)</strong><span>{{ getAmount(@$order->customer_billing->gst_amount) }}</span>
                                </li>
                            @endempty
                            <li>
                                <hr>
                            </li>
                            <li class="d-flex align-items-center justify-content-between mb-4"><strong
                                    class="text-uppercase small font-weight-bold">Total Amount</strong><span
                                    class="text-primary">{{ getAmount(@$order->customer_billing->total) }}</span>
                            </li>
                            @if (@$order->customer_billing->due_amount)
                                <li>
                                    <hr>
                                </li>
                                <li class="d-flex align-items-center justify-content-between mb-4"><strong
                                        class="text-uppercase small font-weight-bold">Payable Amount</strong><span
                                        class="text-primary">{{ getAmount(@$order->customer_billing->due_amount) }}</span>
                                </li>
                            @endif
                    </div>
                </div>
            </div>
        @endisset

    </div>

    @empty(!strip_tags($order->description))
        <div class="modal fade" id="terms-and-conditons{{ $order->id }}" tabindex="-1"
            aria-labelledby="terms-and-conditons-label" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="terms-and-conditons-label">Terms & Conditons</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {!! $order->description !!}
                    </div>
                </div>
            </div>
        </div>
    @endempty
