<div class="container">
    <section class="py-5">
        <div class="container p-0">
            <div class="row">
                @if ($products->count())
                    <div class="col-lg-3 order-2 order-lg-1">
                        @if ($collections->count())
                            <h5 class="text-uppercase mb-4">Categories</h5>
                            @foreach ($collections as $collection)
                                <div class="py-2 px-4 bg-dark text-white mb-3"><strong
                                        class="small text-uppercase fw-bold">{{ $collection->name }}</strong></div>
                                @if ($collection->subCollections->count())
                                    <ul class="list-unstyled small text-muted ps-lg-4 font-weight-normal">
                                        @foreach ($collection->subCollections as $subCollection)
                                            <li class="mb-2"><a class="reset-anchor"
                                                    href="#!">{{ $subCollection->name }}</a>
                                        @endforeach
                                    </ul>
                                @endif
                            @endforeach
                        @endif
                        <h6 class="text-uppercase mb-4">Price range</h6>
                        <div class="price-range pt-4 mb-5">
                            <div id="range"></div>
                            <div class="row pt-2">
                                <div class="col-6"><strong class="small fw-bold text-uppercase">From</strong></div>
                                <div class="col-6 text-end"><strong class="small fw-bold text-uppercase">To</strong>
                                </div>
                            </div>
                        </div>
                        <h6 class="text-uppercase mb-3">Show only</h6>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" id="checkbox_1">
                            <label class="form-check-label" for="checkbox_1">Returns Accepted</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" id="checkbox_2">
                            <label class="form-check-label" for="checkbox_2">Returns Accepted</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" id="checkbox_3">
                            <label class="form-check-label" for="checkbox_3">Completed Items</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" id="checkbox_4">
                            <label class="form-check-label" for="checkbox_4">Sold Items</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" id="checkbox_5">
                            <label class="form-check-label" for="checkbox_5">Deals &amp; Savings</label>
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="checkbox_6">
                            <label class="form-check-label" for="checkbox_6">Authorized Seller</label>
                        </div>
                        <h6 class="text-uppercase mb-3">Buying format</h6>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="radio" name="customRadio" id="radio_1">
                            <label class="form-check-label" for="radio_1">All Listings</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="radio" name="customRadio" id="radio_2">
                            <label class="form-check-label" for="radio_2">Best Offer</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="radio" name="customRadio" id="radio_3">
                            <label class="form-check-label" for="radio_3">Auction</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="radio" name="customRadio" id="radio_4">
                            <label class="form-check-label" for="radio_4">Buy It Now</label>
                        </div>
                    </div>
                    <!-- SHOP LISTING-->
                    <div class="col-lg-9 order-1 order-lg-2 mb-5 mb-lg-0">
                        <div class="row mb-3 align-items-center">
                            <div class="col-lg-6 mb-2 mb-lg-0">
                                <p class="text-sm text-muted mb-0" id="showing">{{ $showing }}</p>
                            </div>
                            <div class="col-lg-6">
                                <ul class="list-inline d-flex align-items-center justify-content-lg-end mb-0">
                                    <li class="list-inline-item text-muted me-3"><a class="reset-anchor p-0"
                                            href="#!"><i class="fas fa-th-large"></i></a></li>
                                    <li class="list-inline-item text-muted me-3"><a class="reset-anchor p-0"
                                            href="#!"><i class="fas fa-th"></i></a></li>
                                    <li class="list-inline-item">
                                        <select class="selectpicker" data-customclass="form-control form-control-sm">
                                            <option value>Sort By </option>
                                            <option value="default">Default sorting </option>
                                            <option value="popularity">Popularity </option>
                                            <option value="low-high">Price: Low to High </option>
                                            <option value="high-low">Price: High to Low </option>
                                        </select>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="row" id="ajax-data">
                            @include('amp.products.pagination')
                        </div>
                    </div>
                @else
                    <div class="col-lg-12 order-1 order-lg-2 mb-5 mb-lg-0">
                        <div class="container text-center">
                            <div class="row justify-content-center">
                                <div class="col-lg-6">
                                    <i class="bi bi-exclamation-triangle display-1 text-primary"></i>
                                    <h1 class="display-1">Sorry!</h1>
                                    <h1 class="mb-4">Product not found</h1>
                                    <p class="mb-4">We’re sorry, There is no product for ordering! Maybe go
                                        to
                                        our home page or try to use a search?</p>
                                    <form action="{{ route('www.products.index') }}"
                                        class="narrow-w form-search d-flex align-items-stretch mb-3"
                                        data-aos="fade-up" data-aos-delay="200" method="get">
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
    </section>
</div>

@push('sub-script')
    <script>
        var range = document.getElementById('range');
        noUiSlider.create(range, {
            range: {
                'min': {{ $min }},
                'max': {{ $max }}
            },
            step: 5,
            start: [{{ $min }}, {{ $max }}],
            margin: 10,
            connect: true,
            direction: 'ltr',
            orientation: 'horizontal',
            behaviour: 'tap-drag',
            tooltips: true,
            format: {
                to: function(value) {
                    return 'Rs. ' + Math.ceil(value);
                },
                from: function(value) {
                    return value.replace('', '');
                }
            }
        });
        $("body").on('click', '.pagination a', function(event) {
            event.preventDefault();
            page = $(this).attr('href').split('page=')[1];
            fetchRecords();
        });
        $('[name="s"]').on('keyup', function() {
            page = '';
            fetchRecords();
        });

        function getParams() {
            var inputs = {};

            search = $("[name=s]").val();

            if (typeof(page) !== "undefined")
                inputs.page = page;

            if (typeof(search) !== "undefined") {
                if (search != "")
                    inputs.search = search;
            }

            var params = [];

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

        function fetchRecords() {

            let params = getParams();

            let url = "{{ $conRoute }}";

            var obj = {
                Title: "{{ $conTitle }}",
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
                success: function(res) {
                    $('#ajax-data').html(res.data.view);
                    $("#showing").text(res.data.showing);
                }
            });
        }
    </script>
@endpush
