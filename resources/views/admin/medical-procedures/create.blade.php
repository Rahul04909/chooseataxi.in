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
                                    <input type="text" class="form-control" name="article_no">
                                </div> --}}
                                <div class="col-12">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Tag Line</label>
                                    <input type="text" class="form-control" name="tag_line">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3"></textarea>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- <div class="card base-product">
                        <div class="card-body">
                            <h5 class="card-title">
                                Pricing
                            </h5>
                            <div class="row gy-2">
                                 <div class="col">
                                    <label class="form-label">Cost</label>
                                    <input type="number" class="form-control" step="0.01" name="cost">
                                </div> 
                                <div class="col">
                                    <label class="form-label">MRP</label>
                                    <input type="text" class="form-control" name="mrp">
                                </div>
                                <div class="col">
                                    <label class="form-label">Price</label>
                                    <input type="text" class="form-control" name="price">
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="has_stock" value="1">
                                        <label class="form-check-label" for="flexCheckDefault">
                                            Check Stock
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 stock" style="display:none">
                                    <label class="form-label">Available Stock</label>
                                    <input type="number" class="form-control" name="stock">
                                </div> 
                            </div>
                        </div>
                    </div> --}}
                    @stack('media')


                    @if ($users->count())
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Doctors
                                </h5>
                                <div class="col-12">
                                    <select name="user_ids[]" multiple class="form-control select2 rounded-0"
                                        data-placeholder="Choose doctors">
                                        @foreach ($users as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($collections->count())
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Specialities
                                </h5>
                                <div class="col-12">
                                    <select name="collection_ids[]" multiple class="form-control select2 rounded-0"
                                        data-placeholder="Choose specialities">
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

                    @if ($products->count())
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Related treatments
                                </h5>
                                <div class="col-12">
                                    <select name="product_ids[]" multiple class="form-control select2 rounded-0"
                                        data-placeholder="Choose specialities">
                                        @foreach ($products as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($medicalProcedures->count())
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Medical Procedures
                                </h5>
                                <div class="col-12">
                                    <select name="medical_procedure_ids[]" multiple class="form-control select2 rounded-0"
                                        data-placeholder="Choose specialities">
                                        @foreach ($medicalProcedures as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($healthCheckups->count())
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Get heath checkups
                                </h5>
                                <div class="col-12">
                                    <select name="health_checkup_ids[]" multiple class="form-control select2 rounded-0"
                                        data-placeholder="Choose specialities">
                                        @foreach ($healthCheckups as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif
                    {{-- <div class="card base-product">
                        <div class="card-body">
                            <h5 class="card-title">
                                About {{ $tnm }}
                            </h5>
                            <div class="row gy-2">
                                <div class="col-6">
                                    <label class="form-label">SKU (Stock Keeping Unit)</label>
                                    <input type="text" class="form-control" name="sku">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Barcode (ISBN, UPC, GTIN, etc.)</label>
                                    <input type="text" class="form-control" name="barcode">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Color</label>
                                    <select name="color_id" class="form-control select2 rounded-0"
                                        data-placeholder="Choose one color">
                                        @foreach ($colors as $color)
                                            <option value="{{ $color->id }}">
                                                {{ $color->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Size</label>
                                    <select name="size_id" class="form-control select2 rounded-0"
                                        data-placeholder="Choose one size">
                                        @foreach ($sizes as $size)
                                            <option value="{{ $size->id }}">
                                                {{ $size->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Material</label>
                                    <select name="material_id" class="form-control select2 rounded-0"
                                        data-placeholder="Choose one material">
                                        @foreach ($materials as $material)
                                            <option value="{{ $material->id }}">
                                                {{ $material->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="has_timer" value="1">
                                    <label class="form-check-label" for="flexCheckDefault">
                                        Add deal timer
                                    </label>
                                </div>
                            </h5>
                            <div class="row gy-2 timer" style="display:none">
                                <div class="col-6">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" class="form-control" name="timer_start_date">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Start Time</label>
                                    <input type="time" class="form-control" name="timer_start_time">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">End Date</label>
                                    <input type="date" class="form-control" name="timer_end_date">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">End Time</label>
                                    <input type="time" class="form-control" name="timer_end_time">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="has_shipping" value="1">
                                    <label class="form-check-label" for="flexCheckDefault">
                                        Shipping
                                    </label>
                                </div>
                            </h5>
                            <div class="row gy-2 shipping" style="display:none">
                                <div class="col">
                                    <label class="form-label">Breadth (in cm)</label>
                                    <input type="number" class="form-control" name="breadth">
                                </div>
                                <div class="col">
                                    <label class="form-label">Weight (in cm)</label>
                                    <input type="number" class="form-control" name="weight">
                                </div>
                                <div class="col">
                                    <label class="form-label">Height (in cm)</label>
                                    <input type="number" class="form-control" name="height">
                                </div>
                                <div class="col">
                                    <label class="form-label">Weight (in Kg)</label>
                                    <input type="number" class="form-control" name="weight" step="0.01">
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="has_faqs" value="1">
                                    <label class="form-check-label">
                                        F.A.Qs
                                    </label>
                                    <button class="btn btn-info btn-sm add-faq float-end" type="button"><i
                                            class="bi bi-plus"></i> Add</button>
                                </div>
                            </h5>
                            <ul class="list-sortable faqs" id="faqs" style="display: none"> </ul>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="has_youtube_videos"
                                        value="1">
                                    <label class="form-check-label">
                                        Youtube Videos
                                    </label>
                                    <button class="btn btn-info btn-sm add-youtube-video float-end" type="button"><i
                                            class="bi bi-plus"></i> Add</button>
                                </div>
                            </h5>
                            <ul class="list-sortable" id="youtube-videos" style="display: none"> </ul>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Meta Tags</div>
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label">Meta Title</label>
                                    <input type="text" name="meta_title" class="form-control">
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


                        @if ($tags->count())
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        Tags
                                    </h5>
                                    <div class="col-12">
                                        <select name="tag_ids[]" multiple class="form-control select2 rounded-0"
                                            data-placeholder="Choose tags">
                                            @foreach ($tags as $tag)
                                                <option value="{{ $tag->id }}">
                                                    {{ $tag->name }}</option>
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
                                        Types
                                    </h5>
                                    <div class="col-12">
                                        <select name="type_ids[]" multiple class="form-control select2 rounded-0"
                                            data-placeholder="Choose types">
                                            @foreach ($types as $type)
                                                <option value="{{ $type->id }}">
                                                    {{ $type->name }}</option>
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
                                        Hospital
                                    </h5>
                                    <div class="col-12">
                                        <select name="brand_id" class="form-control select2 rounded-0"
                                            data-placeholder="Choose one brand">
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}">
                                                    {{ $brand->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($sizes->count())
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        Size
                                    </h5>
                                    <div class="col-12">
                                        <select name="size_id" class="form-control select2-size rounded-0"
                                            data-placeholder="Choose one size">
                                            @foreach ($sizes as $size)
                                                <option value="{{ $size->id }}">
                                                    {{ $size->name }}</option>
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
        $('#images').imageUploader({
            imagesInputName: 'images',
            label: 'Drag & Drop Media',
            extensions: ['.jpg', '.jpeg', '.png', '.JPG', '.JPEG', '.PNG', '.gif', '.svg', '.webp'],
            mimes: ['image/jpeg', 'image/webp', 'image/png', 'image/gif', 'image/svg+xml'],
            maxSize: undefined,
            maxFiles: 15,
        });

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
