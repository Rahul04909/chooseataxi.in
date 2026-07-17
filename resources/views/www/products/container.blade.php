<div class="container">
    <div class="row gy-3 align-items-center">
        @if ($products->count())
            <div class="col-12 wrapper-book">
                @if (Session::has('payment'))
                    <div class="col-12 mt-4 payment-failed">
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong>Sorry!</strong> {{ Session::get('payment') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif
                <div class="py-3">
                    @include('www.products.search', ['date' => true])
                </div>
            </div>
            <div class="col-lg-12">
                <div class="row justify-content-center align-items-center gy-3" id="ajax-data">
                    @include('www.products.pagination')
                </div>
            </div>
        @elseif(getRouteName() != 'www.packages.show')
            <div class="col-lg-12 order-1 order-lg-2 mb-5 mb-lg-0">
                <div class="container text-center">
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <i class="bi bi-exclamation-triangle display-1 text-primary"></i>
                            <h1 class="display-1">Sorry!</h1>
                            <h1 class="mb-4">Cab not found</h1>
                            <p class="mb-4">We’re sorry, There is no product for ordering! Maybe go
                                to
                                our home page or try to use a search?</p>
                            <form action="{{ route('www.products.index') }}"
                                class="narrow-w form-search d-flex align-items-stretch mb-3" data-aos="fade-up"
                                data-aos-delay="200" method="get">
                                <input type="text" name="s" class="form-control px-4"
                                    placeholder="Product name, sku, type..." />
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

<div class="modal fade" id="book-now" tabindex="-1" aria-labelledby="book-now-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="book-now-label"> <img src="{{ config('company.app.logo') }}" class="logo"
                        alt="{{ config('app.name') }}"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="row align-items-center gy-2" id="ajax-form-book-now">
                    <div class="col-12">
                        @include('www.products.search')
                    </div>
                    <div class="col-12">
                        <span class="badge bg-danger"><i class="bi bi-pin-map"></i> Start date:</span> <span>
                            <b>{{ $inputs->startDateTime }}</b>
                        </span>
                    </div>
                    @if (!in_array($inputs->trip, [1, 4]))
                        <div class="col-12">
                            <span class="badge bg-danger"><i class="bi bi-pin-map"></i> End date:</span> <span>
                                <b>{{ $inputs->endDateTime }}</b>
                            </span>
                        </div>
                    @endif

                    <div class="col-12">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" value="{{ @$user->name }}">
                    </div>
                    <div class="col-12">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" value="{{ @$user->email }}">
                    </div>
                    <div class="col-12">
                        <label>Phone</label>
                        <input type="tel" class="form-control" name="phone" value="{{ @$user->phone }}">
                    </div>

                    <div class="col-12">
                        <div class="row gx-4 gy-2 align-items-center">
                            <div class="col-12 col-sm">
                                <div class="payment-option active">
                                    <div class="form-check">
                                        <input class="form-check-input p-2" type="radio" value="1" name="payment"
                                            data-error=".payment-error" checked>
                                        <label class="form-check-label ps-2 fs-6">
                                            Pay 10%
                                        </label>
                                    </div>
                                    <div class="booking-info">Minimum booking amount</div>
                                </div>

                            </div>
                            <div class="col-12 col-sm">
                                <div class="payment-option">
                                    <div class="form-check">
                                        <input class="form-check-input p-2" type="radio" value="2" name="payment"
                                            data-error=".payment-error">
                                        <label class="form-check-label ps-2 fs-6">
                                            Pay 100%
                                        </label>
                                    </div>
                                    <div class="booking-info">Pay Booking amount</div>
                                </div>
                            </div>
                            {{-- <div class="col-12 col-sm">
                                <div class="payment-option">
                                    <div class="form-check">
                                        <input class="form-check-input p-2" type="radio" value="3"
                                            name="payment" data-error=".payment-error">
                                        <label class="form-check-label ps-2 fs-6">
                                            Pay Later
                                        </label>
                                    </div>
                                    <div class="booking-info">Pay on confirmation</div>
                                </div>
                            </div> --}}
                        </div>
                        <div class="payment-error"></div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100 btn-lg">Book Now @ <span
                                class="show-fare"></span></button>
                    </div>
                    <div class="col-12">
                        <div class="ajax-message-book-now"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('sub-script')
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <form name='razorpayform' action="{{ route('www.orders.response-razorpay') }}" method="POST">
        @csrf
        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
    </form>
    <script>
        var inputs = {},
            payment, id, fare, pid, rzp;
        $('[name="phone"]').intlTelInput({
            initialCountry: "in",
            separateDialCode: true,
        }).on('countrychange', function(e, countryData) {
            phone_code = $(this).intlTelInput("getSelectedCountryData").dialCode;
        });

        $(".payment-option").on("click", function() {
            $(".payment-option").removeClass('active');
            $(".payment-option").each(function() {
                $(this).find('input').prop("checked", false);
            });
            $(this).addClass('active');
            $(this).find('input').prop("checked", true);
            payment = $(this).find('input').val();
        });
        $('.set-date').on('change', function() {
            fetchData();
        });

        function fetchData() {
            let params = getParams();
            let url = "{{ url()->current() }}";
            var obj = {
                Title: "{{ @$page->meta_title }}",
                Url: url + params
            };
            history.pushState(obj, obj.Title, obj.Url);

            if (params == "") {
                url += '?ax=1';
            } else {
                url += params + '&ax=1';
            }

            $.ajax({
                url: url,
                type: 'get',
                beforeSend: function() {
                    $('#ajax-data').html(
                        `<div style="background:url({{ asset('www/img/ajax-loader.gif') }});background-repeat: no-repeat;"></div>`
                    );
                },
                success: function(res) {
                    $('#ajax-data').html(res.data.view);
                    inputs = res.data.inputs;
                    $("#trip-timing").find('[name="start_date"]').val(inputs.start_date);
                    $("#trip-timing").find('[name="start_time"]').val(inputs.start_time);
                    if (inputs.trip != 1) {
                        $("#trip-timing").find('[name="end_date"]').val(inputs.end_date);
                        $("#trip-timing").find('[name="end_time"]').val(inputs.end_time);
                    }
                    if (inputs.trip != 3) {
                        inputs.drop = JSON.stringify(inputs.drop);
                    }
                }
            });
        }
        getParams();

        function getParams() {
            inputs = {};
            inputs.trip = {{ $inputs->trip }};
            inputs.phone_code = phone_code;
            inputs.phone = '{{ $inputs->phone }}';
            inputs.pickup = '{{ $inputs->pickup }}';
            inputs.plat = {{ $inputs->plat }};
            inputs.plng = {{ $inputs->plng }};
            inputs.start_date = $("#trip-timing").find('[name="start_date"]').val();
            inputs.start_time = $("#trip-timing").find('[name="start_time"]').val();
            @if (in_array($inputs->trip, [1, 4]))
                inputs.end_date = $("#trip-timing").find('[name="start_date"]').val();
                inputs.end_time = '23:59';
            @else
                inputs.end_date = $("#trip-timing").find('[name="end_date"]').val();
                inputs.end_time = $("#trip-timing").find('[name="end_time"]').val();
            @endif
            inputs.source_url = '{{ $inputs->source_url }}';
            inputs.gc = 0;

            if (inputs.trip != 3) {
                inputs.drop = JSON.stringify(@json(@$inputs->drop));
            } else {
                inputs.city_id = '{{ @$inputs->city_id }}';
                inputs.package_id = '{{ @$inputs->package_id }}';
            }

            let params = [];

            for (var key in inputs) {
                if (inputs.hasOwnProperty(key)) {
                    params.push(key + "=" + encodeURIComponent(inputs[key]));
                }
            }

            if (params.length)
                return '?' + params.join("&");
            else
                return '';
        }
        $(".payment-option").on("click", function() {
            calculateFare();
        });
        $("body").on("click", ".book-now", function() {
            id = $(this).data("id");
            amount = $(this).data("amount");
            calculateFare();
        });

        function calculateFare() {
            $(".payment-option").each(function() {
                if ($(this).find('input').is(":checked")) {
                    payment = $(this).find('input').val();
                }
            });
            switch (payment) {
                case "1":
                    $(".show-fare").text('Rs. ' + Math.round(amount * 10 / 100));
                    break;
                case "2":
                    $(".show-fare").text('Rs. ' + amount);
                    break;

                default:
                    $(".show-fare").text('& Pay later');
                    break;
            }
        }
        $("#ajax-form-book-now").validate({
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
                payment: {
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
                payment: "Please select a payment option",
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
                formdata.append("trip", inputs.trip);
                formdata.append("phone_code", phone_code);
                formdata.append("pickup", inputs.pickup);
                formdata.append("plat", inputs.plat);
                formdata.append("plng", inputs.plng);
                formdata.append("start_date", inputs.start_date);
                formdata.append("start_time", inputs.start_time);
                formdata.append("end_date", inputs.end_date);
                formdata.append("end_time", inputs.end_time);
                formdata.append("source_url", inputs.source_url);
                if (inputs.trip != 3) {
                    formdata.append("drop", inputs.drop);
                } else {
                    formdata.append("city_id", inputs.city_id);
                    formdata.append("package_id", inputs.package_id);
                }
                formdata.append("id", id);
                @isset($tourPackage)
                    formdata.append("pid", {{ $tourPackage->id }});
                @endisset
                formdata.append("booking_url", "{{ url()->current() }}" + getParams());
                $.ajax({
                    url: "{{ route('www.orders.index') }}",
                    type: 'POST',
                    data: formdata,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $(".ajax-message-book-now").html(
                            '<div class="alert alert-info"><i class="fa fa-refresh fa-spin"></i> Please wait... </div>'
                        );
                    },
                    success: function(res) {
                        if (res.data.status == "Booking Confirmed") {
                            window.location.href = res.data.url;
                        } else {
                            let options;

                            options = res.data.payload;

                            options.handler = function(response) {
                                document.getElementById('razorpay_payment_id').value = response
                                    .razorpay_payment_id;
                                document.getElementById('razorpay_signature').value = response
                                    .razorpay_signature;
                                document.razorpayform.submit();
                            };

                            options.modal = {
                                ondismiss: function() {
                                    $(".ajax-message-book-now").html(
                                        '<div class="alert alert-danger">Sorry! Payment is cancelled.</div>'
                                    );
                                },
                                escape: true,
                                backdropclose: false
                            };
                            rzp = new Razorpay(options);
                            rzp.open();
                        }

                    },
                    complete: function() {
                        $(this).find('[type=submit]').removeAttr('disabled');
                        setTimeout(function() {
                            $(".ajax-message-book-now").html('');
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

                        $(".ajax-message-book-now").html('<div class="alert alert-danger">' +
                            response +
                            '</div>');
                    }
                });
                return false;
            }
        });
    </script>
@endpush
