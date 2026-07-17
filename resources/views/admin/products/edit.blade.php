@php
    $preloaded = [];
@endphp
@if ($product->getMedia('images')->count())
    @foreach ($product->getMedia('images') as $image)
        @php
            $preloaded[] = ['id' => $image->id, 'src' => $image->getUrl(), 'alt' => $image['name']];
        @endphp
    @endforeach
@endif
@extends('admin.layouts.app', [
    'title' => 'Edit ' . $tnm,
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
                    'name' => 'Edit ' . $tnm,
                    'routeName' => $rnm,
                    'submit' => true,
                    'preloaded' => $preloaded,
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
                                    <input type="text" class="form-control" name="name" value="{{ $product->name }}">
                                </div>

                                <div class="col-12">
                                    @php
                                        $appUrl = config('app.url') . '/products/' . $product->slug;
                                    @endphp
                                    <label class="form-label">URL <b><a href="{{ $appUrl }}"
                                                target="new">({{ $appUrl }})</a></b></label>
                                    <input type="text" class="form-control" name="slug" value="{{ $product->slug }}">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Tag Line</label>
                                    <input type="text" class="form-control" name="tag_line"
                                        value="{{ $product->tag_line }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Cancellation</label>
                                    <input type="text" class="form-control" name="cancellation"
                                        value="{{ $product->cancellation }}">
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
                                    <input type="number" class="form-control" name="minimum_fare"
                                        value="{{ $product->minimum_fare }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Minimum KM</label>
                                    <input type="number" class="form-control" name="minimum_km"
                                        value="{{ $product->minimum_km }}">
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
                                        value="{{ $product->extra_per_km }}">
                                </div>
                                <div class="col">
                                    <label class="form-label">Compare price per KM</label>
                                    <input type="text" class="form-control" name="compare_price_per_km"
                                        value="{{ $product->compare_price_per_km }}">
                                </div>
                                <div class="col">
                                    <label class="form-label">Price per KM</label>
                                    <input type="text" class="form-control" name="price_per_km"
                                        value="{{ $product->price_per_km }}">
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
                                        <option value="Included" {{ $product->toll == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded" {{ $product->toll == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Tax</label>
                                    <select name="tax" class="form-control">
                                        <option value="Included" {{ $product->tax == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded" {{ $product->tax == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Night charges</label>
                                    <select name="night_charges" class="form-control">
                                        <option value="Included"
                                            {{ $product->night_charges == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded"
                                            {{ $product->night_charges == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Driver allowance</label>
                                    <select name="driver_allowance" class="form-control">
                                        <option value="Included"
                                            {{ $product->driver_allowance == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded"
                                            {{ $product->driver_allowance == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Parking</label>
                                    <select name="parking" class="form-control">
                                        <option value="Included" {{ $product->parking == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded" {{ $product->parking == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Total seats</label>
                                    <input type="number" class="form-control" name="total_seats"
                                        value="{{ $product->total_seats }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Terms and conditions</label>
                                    <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3">{{ $product->description }}</textarea>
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
                            <ul class="list-sortable faqs" id="faqs"
                                {{ !$product->has_faqs ? 'style="display:none' : '' }}>
                                @if ($product->faqs->count())
                                    @foreach ($product->faqs as $faq)
                                        <li class="box mb-3">
                                            <div class="row gx-0">
                                                <div class="col-1"> <a onclick="return false;"
                                                        class="btn btn-outline-dark btn-sm rounded-0"><i
                                                            class="bi bi-grip-vertical"></i></a> </div>
                                                <div class="col-10">
                                                    <div class="row">
                                                        <div class="col-12"> <label class="form-label">Questions </label>
                                                            <input type="text" name="questions[]" class="form-control"
                                                                value="{{ $faq->question }}" fdprocessedid="opzpve">
                                                        </div>
                                                        <div class="col-12"> <label class="form-label">Answers</label>
                                                            <textarea class="form-control" name="answers[]" rows="2">{{ $faq->answer }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-1"> <button
                                                        class="btn btn-danger btn-sm remove-faq float-end rounded-0"
                                                        type="button" fdprocessedid="6t1y5"><i
                                                            class="bi bi-trash"></i></button> </div>
                                            </div>
                                        </li>
                                    @endforeach
                                @endif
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
                            <ul class="list-sortable" id="youtube-videos"
                                {{ !$product->has_youtube_videos ? ' style=display:none' : '' }}>
                                @if ($product->youtubeVideos->count())
                                    @foreach ($product->youtubeVideos as $youtubeVideo)
                                        <li>
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend"> <i
                                                                class="bi bi-grip-vertical input-group-text"></i>
                                                        </div>
                                                        <input type="url" name="youtube_videos[]"
                                                            class="form-control" value="{{ $youtubeVideo->url }}">
                                                        <div class="input-group-append">
                                                            <button
                                                                class="btn btn-danger remove-youtube-video float-end rounded-0"
                                                                type="button" fdprocessedid="3m3lci"><i
                                                                    class="bi bi-trash"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Meta Tags (SEO)</div>
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label">Meta Title</label>
                                    <input type="text" name="meta_title" class="form-control"
                                        value="{{ $product->meta_title }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Keywords</label>
                                    <textarea class="form-control" name="meta_keywords" rows="2">{{ $product->meta_keywords }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Description</label>
                                    <textarea class="form-control" name="meta_description" rows="3">{{ $product->meta_description }}</textarea>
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
                                        <option value="Active" {{ $product->status == 'Active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="Inactive" {{ $product->status == 'Inactive' ? 'selected' : '' }}>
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
                                                <option value="{{ $item->id }}"
                                                    {{ in_array($item->id, $collectionIds) ? 'selected' : '' }}>
                                                    {{ $item->name }}</option>
                                                @foreach ($item->subCollections as $subItem)
                                                    <option value="{{ $subItem->id }}"
                                                        {{ in_array($subItem->id, $collectionIds) ? 'selected' : '' }}>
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
                                                <option value="{{ $brand->id }}"
                                                    {{ $brand->id == $product->brand_id ? 'selected' : '' }}>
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
                                                <option value="{{ $type->name }}"
                                                    {{ $type->name == $product->type ? 'selected' : '' }}>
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
                                                <option value="{{ $type->id }}"
                                                    {{ in_array($type->id, $typeIds) ? 'selected' : '' }}>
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
                                                <option value="{{ $item->id }}"
                                                    {{ in_array($item->id, $serviceCityIds) ? 'selected' : '' }}>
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
                                    @if ($product->getImage('banner_image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $product->id }}" data-media="banner_image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $product->getImage('banner_image', 'x200') }}" alt="">
                                        </div>
                                    @endif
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
                                    value="{{ $product->app_minimum_fare }}">
                            </div>
			<div class="col">
                                <label class="form-label">Minimum KM</label>
                                <input type="number" class="form-control" name="app_minimum_km"
                                    value="{{ $product->app_minimum_km }}">
                            </div>

                            <div class="col">
                                <label class="form-label">Extra per KM</label>
                                <input type="number" class="form-control" step="0.01" name="app_extra_per_km"
                                    value="{{ $product->app_extra_per_km }}">
                            </div>
                            <div class="col">
                                <label class="form-label">Compare price per KM</label>
                                <input type="text" class="form-control" name="app_compare_price_per_km"
                                    value="{{ $product->app_compare_price_per_km }}">
                            </div>
                            <div class="col">
                                <label class="form-label">Price per KM</label>
                                <input type="text" class="form-control" name="app_price_per_km"
                                    value="{{ $product->app_price_per_km }}">
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>

    @stack('image-alt-view')
@endsection

@push('script')
    @stack('media-script')
    @stack('text-area')
    @stack('select2')
    @stack('image-uploader')
    <script>
        @stack('image-uploader-sorting')
        @stack('image-alt-method')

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
                $('.variant-list').fadeIn();
            } else {
                $('.base-product').fadeIn();
                $('.variant-list').fadeOut();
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

        $("#youtube-videos, #variants").sortable({
            placeholder: "ui-state-highlight-youtube-videos"
        }).disableSelection();


        $(wrapper).on("click", ".add-youtube-video", function() {
            $('#youtube-videos').append(
                '<li> <div class="row"> <div class="col-12"> <div class="input-group mb-3"> <div class="input-group-prepend"> <i class="bi bi-grip-vertical input-group-text"></i> </div> <input type="url" name="youtube_videos[]" class="form-control" value=""> <div class="input-group-append"> <button class="btn btn-danger remove-youtube-video float-end rounded-0" type="button"><i class="bi bi-trash"></i></button> </div> </div> </div> </div> </li>'
            );
            $('#youtube-videos').fadeIn();
            $('[name="has_youtube_videos"]').attr('checked', 'checked');
        });
        $(wrapper).on("click", ".remove-youtube-video, .remove-variant", function() {
            $(this).parent().parent().parent().parent().parent().remove();
        });
        $(".select2-color, .select2-size, .select2-material, .select2-brand").select2({
            theme: 'bootstrap-5',
            allowClear: true,
        });
        @if (!$product->color_id)
            $(".select2-color").val('').trigger('change');
        @endif
        @if (!$product->size_id)
            $(".select2-size").val('').trigger('change');
        @endif
        @if (!$product->material_id)
            $(".select2-material").val('').trigger('change');
        @endif
        @if (!$product->brand_id)
            $(".select2-brand").val('').trigger('change');
        @endif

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

                formdata.append("id", {{ $product->id }});

                @stack('image-uploader-asset')

                @stack('get-text-area')

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush