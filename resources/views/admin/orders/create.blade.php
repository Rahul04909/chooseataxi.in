@extends('admin.layouts.app', [
    'title' => 'Add new ' . $tnm,
    'header' => true,
    'aside' => true,
])
@push('style')
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css'>
@endpush
@section('content')
    <main id="main" class="main">
        <form class="section dashboard" id="ajax-form">
            <div class="row">
                @include('admin.components.title-bar', [
                    'name' => 'Add new ' . $tnm,
                    'routeName' => $rnm,
                    'submit' => true,
                ])
                @stack('title-bar-form')
                <div class="col-12 col-sm-8">
                    <div class="card base-product wrapper-form">
                        <div class="card-body">
                            <h5 class="card-title">
                                Trip details <div id="connectionStatus"></div>
                            </h5>
                            <div class="row gy-2">
                                <div class="col-12">
                                    <ul class="trip-types">
                                        <li class="active" data-trip="out-station">Out Station</li>
                                        <li data-trip="local">Local / Airport</li>
                                    </ul>
                                </div>
                                <div class="col-12 out-station">
                                    <div class="row gx-4">
                                        <div class="col-6">
                                            <div class="trip-option active">
                                                <div class="form-check">
                                                    <input class="form-check-input p-2" type="radio" value="1"
                                                        name="out_station" checked>
                                                    <label class="form-check-label ps-2 fs-6">
                                                        One Way Trip
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="trip-option">
                                                <div class="form-check">
                                                    <input class="form-check-input p-2" type="radio" value="2"
                                                        name="out_station">
                                                    <label class="form-check-label ps-2 fs-6">
                                                        Round Trip
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 local" style="display: none">
                                    <div class="row gx-4">
                                        <div class="col-6">
                                            <div class="trip-option active">
                                                <div class="form-check">
                                                    <input class="form-check-input p-2" type="radio" value="3"
                                                        name="local" checked>
                                                    <label class="form-check-label ps-2 fs-6">
                                                        Local / Rental
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="trip-option">
                                                <div class="form-check">
                                                    <input class="form-check-input p-2" type="radio" value="4"
                                                        name="local">
                                                    <label class="form-check-label ps-2 fs-6">
                                                        Airport Transfer
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    @stack('tags')
                                </div>
                                <div class="col-12 inputs">
                                    <div class="row gy-2">
                                        <div class="col-12 pickup">
                                            <label for=""><b>PICK-UP ADDRESS</b></label>
                                            <input type="text" name="pickup" id="pickup"
                                                class="form-control shadow-none"
                                                placeholder="City, Airport, Station, etc." />
                                            <div id="render-pickup"></div>
                                        </div>

                                        <div class="col-12 drop">
                                            <label for=""><b>STOP ADDRESS</b></label>
                                            <div id="render-drops"></div>
                                            <input type="text" name="drop" id="drop"
                                                class="form-control shadow-none" placeholder="NEXT STOP ADDRESS" />
                                            <button type="button" id="add-stop-address"
                                                class="btn btn-outline-secondary mt-2 rounded-3 btn-sm float-end">+
                                                Add
                                                Stop Address</button>
                                            <div class="my-2"></div>
                                        </div>
                                        @if ($cities->count())
                                            <div class="col-12 city" style="display:none">
                                                <label for=""><b>City</b></label>
                                                <select class="form-control shadow-none" name="city_id">
                                                    <option value="" selected="" disabled>---
                                                        Select
                                                        City --- </option>
                                                    @foreach ($cities as $item)
                                                        <option value="{{ $item->id }}"> {{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif
                                        @if ($localPackages->count())
                                            <div class="col-12 package" style="display:none">
                                                <label for=""><b>Package</b></label>
                                                <select class="form-control shadow-none" name="package_id">
                                                    <option value="" selected="" disabled>---
                                                        Select
                                                        Package --- </option>
                                                    @foreach ($localPackages as $item)
                                                        <option value="{{ $item->id }}">
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif

                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for=""><b>Name</b></label> <br>
                                    <input type="text" class="form-control" name="name" value="">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for=""><b>Email</b></label> <br>
                                    <input type="email" class="form-control" name="email" value="">
                                </div>
                                <div class="col-12">
                                    <label for=""><b>CONTACT NO.</b></label> <br>
                                    <input type="tel" data-error=".phone-error" name="phone"
                                        class="form-control shadow-none phone-number" placeholder="CONTACT NO."
                                        pattern="[1-9]{1}[0-9]{9}" />
                                    <div class="phone-error"></div>
                                </div>
                                <div class="col-6">
                                    <label for=""><b>Start date</b></label>
                                    <input type="date" name="start_date"class="form-control set-date shadow-none"
                                        placeholder="Start date" min="{{ date('Y-m-d') }}" />
                                </div>
                                <div class="col-6">
                                    <label for=""><b>Start time</b></label>
                                    <input type="time" name="start_time"class="form-control set-date shadow-none"
                                        placeholder="Start time" />
                                </div>
                                <div class="col-6 end-date" style="display: none;">
                                    <label for=""><b>End date</b></label>
                                    <input type="date" name="end_date"class="form-control set-date shadow-none"
                                        placeholder="End date" min="{{ date('Y-m-d') }}" />
                                </div>
                                <div class="col-6 end-time" style="display: none;">
                                    <label for=""><b>End time</b></label>
                                    <input type="time" name="end_time"class="form-control set-date shadow-none"
                                        placeholder="End time" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card base-product">
                        <div class="card-body">
                            <h5 class="card-title">
                                Cab Details
                            </h5>
                            <div class="row justify-content-center align-items-center">
                                <div class="col-12 col-sm-3 position-relative">
                                    <img src="" class="img-fluid rounded-2" alt="">
                                </div>
                                <div class="col-12 col-sm-9">
                                    <div class="col-12">
                                        <select class="form-control shadow-none" name="product_id">
                                            <option value="" selected="" disabled>---
                                                Select
                                                Product --- </option>
                                            @foreach ($products as $item)
                                                <option value="{{ $item->id }}">
                                                    {{ $item->name }} -
                                                    [{{ implode(', ', $item->collections->pluck('name')->toArray()) }}]
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label">Extra price/ KM</label>
                                            <input type="number" class="form-control" name="extra_per_km"
                                                value="">
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label">Total seats</label>
                                            <input type="number" class="form-control" name="total_seats"
                                                value="">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Toll</label>
                                            <select name="toll" class="form-control">
                                                <option value="Included">
                                                    Included
                                                </option>
                                                <option value="Excluded">
                                                    Excluded</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Tax</label>
                                            <select name="tax" class="form-control">
                                                <option value="Included">
                                                    Included
                                                </option>
                                                <option value="Excluded">
                                                    Excluded</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Night charges</label>
                                            <select name="night_charges" class="form-control">
                                                <option value="Included">
                                                    Included
                                                </option>
                                                <option value="Excluded">
                                                    Excluded</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Driver allowance</label>
                                            <select name="driver_allowance" class="form-control">
                                                <option value="Included">
                                                    Included
                                                </option>
                                                <option value="Excluded">
                                                    Excluded</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Parking</label>
                                            <select name="parking" class="form-control">
                                                <option value="Included">
                                                    Included
                                                </option>
                                                <option value="Excluded">
                                                    Excluded</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Total Kms</label>
                                            <input type="number" class="form-control" name="distance" value="">
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">Cancellation</label>
                                            <input type="text" class="form-control" name="cancellation"
                                                value="">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Description</label>
                                            <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3"></textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Note</label>
                                            <textarea class="form-control" name="note" placeholder="Any note?" rows="2"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card border-0 rounded-0 bg-light p-lg-4">
                        <h5 class="text-uppercase mb-4">Payment SUMMARY <span class="badge bg-success float-end"></span>
                        </h5>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="d-flex align-items-center justify-content-between"><strong
                                        class="text-uppercase small font-weight-bold">Subtotal</strong> <input
                                        type="number" name="subtotal" class="form-control shadow-none w-50"
                                        value="" />
                                </li>
                                <li class="my-3"></li>
                                <li class="d-flex align-items-center justify-content-between"><strong
                                        class="text-uppercase small font-weight-bold">Paid Amount
                                    </strong>
                                    <input type="number" name="paid_amount" class="form-control shadow-none w-50"
                                        value="" />
                                </li>

                                <li class="my-3"></li>
                                <li class="d-flex align-items-center justify-content-between"><strong
                                        class="text-uppercase small font-weight-bold">Discount</strong><input
                                        type="number" name="discount" class="form-control shadow-none w-50"
                                        value="" />
                                </li>

                                <li class="my-3"></li>
                                <li class="d-flex align-items-center justify-content-between">
                                    <div class="w-50">
                                        <strong class="text-uppercase small font-weight-bold">Coupon Discount
                                        </strong>
                                    </div>
                                    <input type="text" name="coupon_code" class="form-control shadow-none w-25"
                                        value="" />
                                    <input type="number" name="coupon_discount" class="form-control shadow-none w-25"
                                        value="" />

                                </li>

                                <li class="my-3"></li>
                                <li class="d-flex align-items-center justify-content-between mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input shadow-none" name="gst" type="checkbox"
                                            value="1">
                                        <label class="form-check-label">
                                            GST
                                            ({{ config('company.gst_charge') }} %)
                                        </label>
                                    </div>
                                    <span class="text-success small">
                                        NA</span>
                                </li>

                                <li>
                                    <hr>
                                </li>
                                <li class="d-flex align-items-center justify-content-between mb-4"><strong
                                        class="text-uppercase small font-weight-bold">Total Amount</strong><span
                                        class="text-primary"></span>
                                </li>

                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="position-sticky" style="top:11%;">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Status
                                </h5>
                                <div>
                                    <select name="status" class="form-control">
                                        <option value="Booking Pending">
                                            Booking Pending
                                        </option>
                                        <option value="Booking Confirmed">
                                            Booking Confirmed</option>
                                        <option value="Booking Cancelled">
                                            Booking Cancelled</option>
                                        <option value="Booking Refunded">
                                            Booking Refunded</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Booking Commission
                                </h5>
                                <div>
                                    <input type="text" class="form-control" name="commission" value="">
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Show in app
                                </h5>
                                <div>
                                    <select name="show_in_app" class="form-control">
                                        <option value="Yes">
                                            Yes
                                        </option>
                                        <option value="No">
                                            No</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Payment mode
                                </h5>
                                <div class="row gy-2">
                                    <div class="col-12">
                                        <select name="payment_mode" class="form-control">
                                            <option value="Online">
                                                Online
                                            </option>
                                            <option value="Offline">
                                                Offline</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for=""><b>Payment confirmed</b></label>
                                        <input type="text" name="payment_confirmed" class="form-control shadow-none"
                                            value="" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if (Route::has($rnm . '.media'))
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Image</div>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    @if ($order->getImage('image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $order->id }}" data-media="image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $order->getImage('image', 'x200') }}" alt="">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </main>
@endsection

@push('script')
    @stack('media-script')
    @stack('text-area')
    @stack('select2')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('google.google_search_key') }}&libraries=places">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput-jquery.min.js'></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput-jquery.min.js'></script>

    <script>
        var wrapperForm = $(".wrapper-form"),
            selection = true,
            trip = 1,
            phone_code = "91",
            pickup,
            plat,
            plng,
            drops = [];

        $('[name="phone"]').intlTelInput({
            initialCountry: "in",
            separateDialCode: true,
        }).on('countrychange', function(e, countryData) {
            phone_code = $(this).intlTelInput("getSelectedCountryData").dialCode;
        });

        $(".trip-types li").on("click", function() {
            $(".trip-types li").removeClass('active');
            $(this).addClass('active');
            if ($(this).data('trip') == "local") {
                $(".local .trip-option").each(function() {
                    if ($(this).find('input').is(":checked")) {
                        trip = $(this).find('input').val();
                    }
                });
            } else {
                $(".out-station .trip-option").each(function() {
                    if ($(this).find('input').is(":checked")) {
                        trip = $(this).find('input').val();
                    }
                });
            }
            fields(trip);
        });

        $(".local .trip-option").on("click", function() {
            $(".local .trip-option").removeClass('active');
            $(".local .trip-option").each(function() {
                $(this).find('input').prop("checked", false);
            });
            $(this).addClass('active');
            $(this).find('input').prop("checked", true);
            trip = $(this).find('input').val();
            fields(trip);
        });

        $(".out-station .trip-option").on("click", function() {
            $(".out-station .trip-option").removeClass('active');
            $(".out-station .trip-option").each(function() {
                $(this).find('input').prop("checked", false);
            });
            $(this).addClass('active');
            $(this).find('input').prop("checked", true);
            trip = $(this).find('input').val();
            fields(trip);
        });

        function fields(trip) {
            trip = typeof trip == "string" ? parseInt(trip) : trip;
            switch (trip) {
                case 1:
                    $(".city,.package,.end-date,.end-time,.local").hide();
                    $(".drop, #add-stop-address, .out-station").show();
                    break;
                case 2:
                    $(".city,.package,.local").hide();
                    $(".drop,.end-date,.end-time, #add-stop-address, .out-station").show();
                    break;
                case 3:
                    $(".drop,#add-stop-address,.end-date,.end-time, .out-station").hide();
                    $(".city,.package,.local").show();
                    break;
                case 4:
                    $(".city,.package,.end-date,.end-time, .out-station,#add-stop-address").hide();
                    $(".drop,.local").show();
                    break;

                default:
                    break;
            }
        }
        document.addEventListener("DOMContentLoaded", function(event) {
            var pickupPlace = new google.maps.places.Autocomplete(document.getElementById('pickup'));
            pickupPlace.setComponentRestrictions({
                country: ["in"],
            });
            var dropPlace = new google.maps.places.Autocomplete(document.getElementById('drop'));
            dropPlace.setComponentRestrictions({
                country: ["in"],
            });

            google.maps.event.addListener(pickupPlace, 'place_changed', function() {
                selection = true;
                let selector = document.getElementById("pickup");
                pickup = selector.value;
                selector.style.display = 'none';
                selector.value = "";

                selector = pickupPlace.getPlace();
                plat = selector.geometry.location.lat();
                plng = selector.geometry.location.lng();
                renderPickup();
            });

            google.maps.event.addListener(dropPlace, 'place_changed', function() {
                selection = true;
                let location = {};
                let selector = document.getElementById("drop");
                location.drop = selector.value;
                selector.style.display = 'none';

                selector = dropPlace.getPlace();
                location.dlat = selector.geometry.location.lat();
                location.dlng = selector.geometry.location.lng();

                drops.push(location);
                renderDrops();
            });
        });

        function renderPickup() {
            let selector = document.getElementById("render-pickup");
            selector.style.display = "block";

            selector.innerHTML =
                `<div class="alert select-address alert-warning alert-dismissible fade show border-1 py-1 my-2" role="alert">${pickup}<button type="button" class="btn-close p-2 pickup-deselect" data-bs-dismiss="alert" aria-label="Close"></button> </div>`;
        }

        function renderDrops() {
            drops.filter((location,
                index) => drops.indexOf(location) === index);
            if (trip != 3 && drops.length) {
                for (var i = 0; i < drops.length; i++) {
                    if (drops[i].drop == pickup) {
                        drops.splice(i, 1);
                    }
                }
            }
            if (drops.length == 0) {
                document.getElementById("render-drops").innerHTML = '';
                document.getElementById("drop").style.display = 'block';
                document.getElementById("drop").value = '';
                selection = false;
            } else {
                document.getElementById("render-drops").style.display = 'block';
                document.getElementById("render-drops").innerHTML = '';
                for (var i = 0; i < drops.length; i++) {
                    document.getElementById("render-drops").innerHTML +=
                        `<div class="alert select-address alert-warning alert-dismissible fade show border-1 py-1 ${i == 0?'my-2':''}" role="alert">${drops[i].drop}<button type="button" class="btn-close p-2 drop-deselect" data-index="${i}" data-bs-dismiss="alert" aria-label="Close"></button> </div>`;
                }
            }
        }

        wrapperForm.on("click", ".pickup-deselect", function() {
            $("#pickup").css('display', 'block');
            pickup = "";
        });

        wrapperForm.on("click", ".drop-deselect", function() {
            drops.splice($(this).data('index'), 1);
            renderDrops();
        });

        wrapperForm.on("click", "#add-stop-address", function() {
            document.getElementById("drop").style.display = 'block';
            document.getElementById("drop").value = '';
        });

        $("#pickup, #drop").on('keyup', function() {
            selection = false;
        });


        $("#ajax-form").validate({
            rules: {
                name: {
                    required: true,
                },
                phone: {
                    required: true,
                    digits: true,
                },
                email: {
                    required: true,
                    email: true,
                },
                pickup: {
                    required: true,
                },
                drop: {
                    required: true,
                },
                city: {
                    required: true,
                },
                package: {
                    required: true,
                },
                status: {
                    required: true,
                },
            },
            messages: {
                name: "*Please enter name",
                status: "*Please select status",
                pickup: "Please enter pickup address",
                drop: "Please enter drop address",
                city: "Please select a city",
                package: "Please select a package",
                phone: {
                    required: "Please enter your phone no.",
                    digits: "Only allow number",
                },
                email: {
                    required: "Please enter email id",
                    email: "Please enter valid email id",
                },
            },
            submitHandler: function(form) {

                // if (selection == false) {
                //     $(ajaxMessage).html(
                //         '<div class="alert alert-danger">Please enter stop address</div>');
                // }

                $(this).find('[type=submit]').attr('disabled', '');

                let formdata = new FormData(form);

                formdata.append("phone_code", phone_code);
                formdata.append("pickup", pickup);
                formdata.append("plat", plat);
                formdata.append("plng", plng);

                if (trip != 3) {
                    if (!drops.length) {
                        $(ajaxMessage).html(
                            '<div class="alert alert-danger">Please enter stop address</div>');
                        return false;
                    }
                    formdata.append("drop", JSON.stringify(drops));
                }
                trip = typeof trip == "string" ? parseInt(trip) : trip;
                switch (trip) {
                    case 1:
                        formdata.append("type", "One Way Trip");
                        break;
                    case 2:
                        formdata.append("type", "Round Trip");
                        break;
                    case 3:
                        formdata.append("type", "Local / Rental Trip");
                        break;
                    case 4:
                        formdata.append("type", "Airport Transfer");
                        break;
                    default:
                        formdata.append("type", "One Way Trip");
                        break;
                }

                @stack('get-text-area')

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
