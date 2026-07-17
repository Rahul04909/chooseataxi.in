@php
    use App\Models\Slider;
    use App\Models\Collection;
    use App\Models\Package;
    use App\Models\ServiceCity;
    $slider = Slider::where(['status' => 'Active', 'type' => 'Slider'])
        ->orderBy('position', 'asc')
        ->limit(5)
        ->first();
    $cIds = [1, 2, 3];
    $tripTypes = Collection::where(['status' => 'Active'])
        ->whereIn('id', $cIds)
        ->orderByRaw('FIELD(id , ' . implode(',', $cIds) . ') ASC')
        ->get();
    $localPackages = Package::getCityQuery()
        ->where(['packages.status' => 'Active', 'packages.type' => 'Local Package'])
        ->orderBy('packages.position', 'ASC')
        ->get();
    $cities = ServiceCity::where(['status' => 'Active'])
        ->orderBy('name', 'ASC')
        ->get();
@endphp

<div style="background-image: url({{ @$image ? $image : ($slider ? $slider->getImage('md_image') : '') }})"
    id="booking-form">
    <div class="container">
        <div class="row py-3">
            <div class="col-sm-7 order-2 order-sm-1">
                <h1>{{ @$heading ? $heading : 'All india cab booking services' }}</h1>
                <p>{{ @$tagLine ? $tagLine : 'booking services' }}</p>
            </div>
            <style>
                .top-line-border {
                    border-top-left-radius: 20px;
                    border-top-right-radius: 20px;
                }

                .top-line {
                    color: white;
                    text-align: center;
                    background-color: #000;

                }
            </style>
            <div class="col-12 col-sm-5 bg-white p-0 order-1 order-sm-2 top-line-border">
                <div class="top-line top-line-border">All india cab services </div>
                <form id="search-ajax-form" class="wrapper p-3">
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
                                    <input type="text" name="pickup" id="pickup" class="form-control shadow-none"
                                        placeholder="City, Airport, Station, etc." />
                                    <div id="render-pickup"></div>
                                </div>

                                <div class="col-12 drop">
                                    <label for=""><b>STOP ADDRESS</b></label>
                                    <div id="render-drops"></div>
                                    <input type="text" name="drop" id="drop" class="form-control shadow-none"
                                        placeholder="NEXT STOP ADDRESS" />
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
                                                <option value="{{ $item->id }}"
                                                    data-city-id="{{ $item->service_city_id }}" style="display: none;">
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                            </div>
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
                        <div class="col-12">
                            <button class="btn btn-primary w-100 py-3" type="submit">
                                SEARCH CAB
                            </button>
                        </div>
                        <div class="col-12">
                            <div class="ajax-message"></div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('google.google_search_key') }}&libraries=places">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput-jquery.min.js'></script>
    <script>
        var wrapper = $(".wrapper"),
            selection = false,
            trip = 1,
            phone_code = "91",
            pickup = "",
            date = moment().add({{ config('trip.pre_minutes') }}, 'minutes'),
            startDate = date.format('YYYY-MM-DD'),
            startTime = date.format('HH:mm'),
            endDate = date.format('YYYY-MM-DD'),
            endTime = date.format('23:59'),
            plat, plng,
            drops = [],
            gc = true;
        setDates();
        $('[name="city_id"]').on("change", function() {
            let city = $('[name="city_id"]').val();
            // $('[name="package_id"] option:selected').prop("selected", false);
            $('[name="package_id"] option').each(function() {
                $(this).removeAttr('selected').hide();
            });
            $('[name="package_id"] option[data-city-id="' + city + '"]').show();;
        });
        $(".set-date").on("change keyup", function() {
            startDate = $('[name="start_date"]').val();
            startTime = $('[name="start_time"]').val();
            endDate = $('[name="end_date"]').val();
            endTime = $('[name="end_time"]').val();

            if (dateConvert(startDate + ' ' + startTime).diff(dateConvert(date.format(
                    'YYYY-MM-DD HH:mm')), 'minutes') < {{ config('trip.pre_minutes') }}) {
                startDate = date.format('YYYY-MM-DD');
                startTime = date.format('HH:mm');
            }
            if (dateConvert(endDate + ' ' + endTime).diff(dateConvert(date.format(
                    'YYYY-MM-DD HH:mm')), 'minutes') < {{ config('trip.pre_minutes') }}) {
                endDate = date.format('YYYY-MM-DD');
                endTime = date.format('23:59');
            }

            if (dateConvert(endDate + ' ' + endTime).diff(dateConvert(startDate + ' ' + startTime), 'minutes') <=
                0) {
                endDate = startDate;
                endTime = date.format('23:59');
            }
            setDates();
        });

        function dateConvert(date) {
            return moment(date, 'YYYY-MM-DD HH:mm', "L");
        }

        function setDates() {
            $('[name="start_date"]').val(startDate);
            $('[name="start_time"]').val(startTime);
            $('[name="end_date"]').val(endDate);
            $('[name="end_time"]').val(endTime);
        }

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
            switch (trip) {
                case "1":
                    $(".city,.package,.end-date,.end-time,.local").hide();
                    $(".drop, #add-stop-address, .out-station").show();

                    break;
                case "2":
                    $(".city,.package,.local").hide();
                    $(".drop,.end-date,.end-time, #add-stop-address, .out-station").show();
                    break;
                case "3":
                    $(".drop,#add-stop-address,.end-date,.end-time, .out-station").hide();
                    $(".city,.package,.local").show();
                    break;
                case "4":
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

        wrapper.on("click", ".pickup-deselect", function() {
            $("#pickup").css('display', 'block');
            pickup = "";
        });

        wrapper.on("click", ".drop-deselect", function() {
            drops.splice($(this).data('index'), 1);
            renderDrops();
        });

        wrapper.on("click", "#add-stop-address", function() {
            document.getElementById("drop").style.display = 'block';
            document.getElementById("drop").value = '';
        });

        $("#pickup, #drop").on('keyup', function() {
            selection = false;
        });

        $("#search-ajax-form").validate({
            rules: {
                pickup: {
                    required: true,
                },
                drop: {
                    required: true,
                },
                phone: {
                    required: true,
                    digits: true,
                },
                city: {
                    required: true,
                },
                package: {
                    required: true,
                },
            },
            messages: {
                pickup: "Please enter pickup address",
                drop: "Please enter drop address",
                city: "Please select a city",
                package: "Please select a package",
                phone: {
                    required: "Please enter your phone no.",
                    digits: "Only allow number",
                },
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

                let request = {};
                request.trip = trip;
                request.phone_code = phone_code;
                request.phone = $('[name="phone"]').val();
                if (phone_code == "91" && (request.phone).length != 10) {
                    $(ajaxMessage).html(
                        '<div class="alert alert-danger">Please enter 10 digits number.</div>');
                    return false;
                }
                request.pickup = pickup;
                request.plat = plat;
                request.plng = plng;
                request.start_date = startDate;
                request.start_time = startTime;
                request.end_date = endDate;
                request.end_time = endTime;
                request.source_url = '{{ url()->current() }}';
                request.gc = 1;

                if (trip != 3) {
                    if (!drops.length) {
                        $(ajaxMessage).html(
                            '<div class="alert alert-danger">Please enter stop address</div>');
                        return false;
                    }
                    request.drop = JSON.stringify(drops);
                } else {
                    request.city_id = $('[name="city_id"]').val();
                    request.package_id = $('[name="package_id"]').val();
                }

                let params = [];

                for (var key in request) {
                    if (request.hasOwnProperty(key)) {
                        params.push(key + "=" + encodeURIComponent(request[key]));
                    }
                }

                $(this).find('[type=submit]').attr('disabled', '');

                window.location.href =
                    "{{ route('www.products.search') }}" + '?' + params.join("&")

                return false;
            }
        });
    </script>
@endpush
