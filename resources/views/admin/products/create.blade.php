@extends('admin.layouts.app', [
    'title' => 'Add new ' . $tnm,
    'header' => true,
    'aside' => true,
])
@push('style')
    <style>
        .box {
            padding: 3px;
            box-shadow: 0px 4px 4px 0px rgb(28 80 43 / 10%);
            transition: background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            transition: 0.3s;
            background: white;
        }

        .ui-state-highlight-faqs {
            height: 100px !important;
            background-color: #bdc6d3;
            border: 1px dashed #d7d7d7;
        }

        .ui-state-highlight-youtube-videos {
            height: 45px !important;
            background-color: #bdc6d3;
            border: 1px dashed #d7d7d7;
        }
    </style>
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
                    <div class="card">
                        <div class="card-body">
                            <div class="row gy-2">
                                {{-- <div class="col-12">
                                    <label class="form-label">Article No.</label>
                                    <input type="text" class="form-control" name="article_no"
                                        value="{{ $product->article_no }}">
                                </div> --}}
                                <div class="col-12">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" value="">
                                </div>


                                <div class="col-12">
                                    <label class="form-label">Tag Line</label>
                                    <input type="text" class="form-control" name="tag_line" value="">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Cancellation</label>
                                    <input type="text" class="form-control" name="cancellation" value="">
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Minimum Km & fare
                            </h5>
                            <div class="row gy-2">
                                <div class="col-6">
                                    <label class="form-label">Minimum Fare</label>
                                    <input type="number" class="form-control" name="minimum_fare" value="">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Minimum KM</label>
                                    <input type="number" class="form-control" name="minimum_km" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Pricing
                            </h5>
                            <div class="row gy-2">
                                <div class="col">
                                    <label class="form-label">Extra per KM</label>
                                    <input type="number" class="form-control" step="0.01" name="extra_per_km"
                                        value="">
                                </div>
                                <div class="col">
                                    <label class="form-label">Compare price per KM</label>
                                    <input type="text" class="form-control" name="compare_price_per_km" value="">
                                </div>
                                <div class="col">
                                    <label class="form-label">Price per KM</label>
                                    <input type="text" class="form-control" name="price_per_km" value="">
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card base-product">
                        <div class="card-body">
                            <h5 class="card-title">
                                Assets
                            </h5>
                            <div class="row gy-2">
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
                                    <label class="form-label">Total seats</label>
                                    <input type="number" class="form-control" name="total_seats" value="">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Terms and conditions</label>
                                    <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    @stack('media')

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                F.A.Qs
                                <button class="btn btn-info btn-sm add-faq float-end" type="button"><i
                                        class="bi bi-plus"></i> Add</button>
                            </h5>
                            <ul class="list-sortable faqs" id="faqs" style="display:none">

                            </ul>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Youtube Videos
                                <button class="btn btn-info btn-sm add-youtube-video float-end" type="button"><i
                                        class="bi bi-plus"></i> Add</button>
                            </h5>
                            <ul class="list-sortable" id="youtube-videos" style="display:none">

                            </ul>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Meta Tags (SEO)</div>
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label">Meta Title</label>
                                    <input type="text" name="meta_title" class="form-control" value="">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Keywords</label>
                                    <textarea class="form-control" name="meta_keywords" rows="2"></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Description</label>
                                    <textarea class="form-control" name="meta_description" rows="3"></textarea>
                                </div>
                            </div>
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
                                        <option value="Active">
                                            Active
                                        </option>
                                        <option value="Inactive">
                                            Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @if ($collections->count())
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        Trip types
                                    </h5>
                                    <div class="col-12">
                                        <select name="collection_ids[]" multiple class="form-control select2 rounded-0"
                                            data-placeholder="Choose trip types">
                                            @foreach ($collections as $item)
                                                <option value="{{ $item->id }}">
                                                    {{ $item->name }}</option>
                                                @foreach ($item->subCollections as $subItem)
                                                    <option value="{{ $subItem->id }}">
                                                        -
                                                        {{ $subItem->name }}
                                                    </option>
                                                @endforeach
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($brands->count())
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        Car model
                                    </h5>
                                    <div class="col-12">
                                        <select name="brand_id" class="form-control select2-brand rounded-0"
                                            data-placeholder="Choose model">
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}">
                                                    {{ $brand->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($types->count())
<div class="card">
    <div class="card-body">
        <h5 class="card-title">
            App Car type
        </h5>
        <div class="col-12">
            <select name="type" class="form-control select2 rounded-0"
                data-placeholder="Choose car type">
                @foreach ($types as $type)
                    <option value="{{ $type->name }}">
                        {{ $type->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        Car type
                                    </h5>
                                    <div class="col-12">
                                        <select name="type_ids[]" multiple class="form-control select2 rounded-0"
                                            data-placeholder="Choose car types">
                                            @foreach ($types as $type)
                                                <option value="{{ $type->id }}">
                                                    {{ $type->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($serviceCities->count())
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        Service cities
                                    </h5>
                                    <div class="col-12">
                                        <select name="service_city_ids[]" multiple class="form-control select2 rounded-0"
                                            data-placeholder="Choose service cities">
                                            @foreach ($serviceCities as $item)
                                                <option value="{{ $item->id }}">
                                                    {{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endif


                        @if (Route::has($rnm . '.media'))
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Banner Image</div>
                                    <input type="file" name="banner_image" class="form-control" accept="image/*">

                                </div>
                            </div>
                        @endif
                    </div>
                </div>
<div class="card bg-light">
    <div class="card-body">
        <h5 class="card-title">
            App Pricing (For App)
        </h5>
        <div class="row gy-2">
            <div class="col">
                <label class="form-label">Minimum Fare</label>
                <input type="number" class="form-control" name="app_minimum_fare"
                    value="">
            </div>
<div class="col">
                                <label class="form-label">Minimum KM</label>
                                <input type="number" class="form-control" name="app_minimum_km"
                                    value="">
                            </div>

            <div class="col">
                <label class="form-label">Extra per KM</label>
                <input type="number" class="form-control" step="0.01" name="app_extra_per_km"
                    value="">
            </div>
            <div class="col">
                <label class="form-label">Compare price per KM</label>
                <input type="text" class="form-control" name="app_compare_price_per_km"
                    value="">
            </div>
            <div class="col">
                <label class="form-label">Price per KM</label>
                <input type="text" class="form-control" name="app_price_per_km"
                    value="">
            </div>

        </div>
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
    @stack('image-uploader')
    <script>
        $('[name="has_stock"]').on("click", function() {
            if ($(this).is(':checked')) {
                $('.stock').fadeIn();
            } else {
                $('.stock').fadeOut();
            }
        });

        $('[name="has_timer"]').on("click", function() {
            if ($(this).is(':checked')) {
                $('.timer').fadeIn();
            } else {
                $('.timer').fadeOut();
            }
        });

        $('[name="has_shipping"]').on("click", function() {
            if ($(this).is(':checked')) {
                $('.shipping').fadeIn();
            } else {
                $('.shipping').fadeOut();
            }
        });

        $('[name="has_variants"]').on("click", function() {
            if ($(this).is(':checked')) {
                $('.base-product').fadeOut();
            } else {
                $('.base-product').fadeIn();
            }
        });

        $('[name="has_faqs"]').on("click", function() {
            if ($(this).is(':checked')) {
                $('#faqs').fadeIn();
            } else {
                $('#faqs').fadeOut();
            }
        });

        $("#faqs").sortable({
            placeholder: "ui-state-highlight-faqs"
        }).disableSelection();

        $(wrapper).on("click", ".add-faq", function() {
            $('#faqs').append(
                '<li class="box mb-3"> <div class="row gx-0"> <div class="col-1"> <a onclick="return false;" class="btn btn-outline-dark btn-sm rounded-0"><i class="bi bi-grip-vertical"></i></a> </div> <div class="col-10"> <div class="row"> <div class="col-12"> <label class="form-label">Questions </label> <input type="text" name="questions[]" class="form-control" value=""> </div> <div class="col-12"> <label class="form-label">Answers</label> <textarea class="form-control" name="answers[]" rows="2"></textarea> </div> </div> </div> <div class="col-1"> <button class="btn btn-danger btn-sm remove-faq float-end rounded-0" type="button"><i class="bi bi-trash"></i></button> </div> </div></li>'
            );
            $('#faqs').fadeIn();
            $('[name="has_faqs"]').attr('checked', 'checked');
        });
        $(wrapper).on("click", ".remove-faq", function() {
            $(this).parent().parent().parent().remove();
        });

        $('[name="has_youtube_videos"]').on("click", function() {
            if ($(this).is(':checked')) {
                $('#youtube-videos').fadeIn();
            } else {
                $('#youtube-videos').fadeOut();
            }
        });

        $("#youtube-videos").sortable({
            placeholder: "ui-state-highlight-youtube-videos"
        }).disableSelection();


        $(wrapper).on("click", ".add-youtube-video", function() {
            $('#youtube-videos').append(
                '<li> <div class="row"> <div class="col-12"> <div class="input-group mb-3"> <div class="input-group-prepend"> <i class="bi bi-grip-vertical input-group-text"></i> </div> <input type="url" name="youtube_videos[]" class="form-control" value=""> <div class="input-group-append"> <button class="btn btn-danger remove-youtube-video float-end rounded-0" type="button"><i class="bi bi-trash"></i></button> </div> </div> </div> </div> </li>'
            );
            $('#youtube-videos').fadeIn();
            $('[name="has_youtube_videos"]').attr('checked', 'checked');
        });
        $(wrapper).on("click", ".remove-youtube-video", function() {
            $(this).parent().parent().parent().parent().parent().remove();
        });

        $(".select2").val('').trigger('change');
        $("#ajax-form").validate({
            rules: {
                name: {
                    required: true,
                },
                status: {
                    required: true,
                },
            },
            messages: {
                name: "*Please enter name",
                status: "*Please select status",
            },
            submitHandler: function(form) {

                $(this).find('[type=submit]').attr('disabled', '');

                let formdata = new FormData(form);

                @stack('get-text-area')


                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
