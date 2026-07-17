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
                <div class="col-12 col-sm-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title"></div>
                            <div class="row">
                                <div class="col-4">
                                    <img src="{{ $variant->product->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                                </div>
                                <div class="col-6">
                                    <div class="card-title">{{ $variant->product->name }}</div>
                                    <p>Status:{{ $variant->product->status }} </p>
                                    <p><a href="{{ route('products.edit', $variant->product->id) }}">Back to Product</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Variants <a class="btn btn-info btn-sm float-end"
                                    href="{{ route('products.variants.create', $variant->product->id) }}"><i
                                        class="bi bi-plus"></i>
                                    Add</a></div>
                            @foreach ($variant->product->variants as $productVariant)
                                <a href="{{ route($rnm . '.variants.edit', ['id' => $variant->product->id, 'variantId' => $productVariant->id]) }}"
                                    class="row {{ $productVariant->id == $variant->id ? 'border border-2 border-success' : '' }}"
                                    aria-current="true">
                                    <div class="col-2">
                                        <img src="{{ $productVariant->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                                    </div>
                                    <div class="col-10">
                                        <div class="card-title">{{ $productVariant->name }}</div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="row gy-2">
                                <div class="col-12">
                                    @stack('title-bar')
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name"
                                        value="{{ $variant->name }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Tag Line</label>
                                    <input type="text" class="form-control" name="tag_line"
                                        value="{{ $variant->tag_line }}">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3">{{ $variant->description }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-control">
                                        <option value="Active" {{ $variant->status == 'Active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="Inactive" {{ $variant->status == 'Inactive' ? 'selected' : '' }}>
                                            Inactive</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card info-card sales-card">
                        <div class="card-body">
                            <div class="card-title">Media</div>
                            <div class="row">
                                <div class="col-12">
                                    <div id="images"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card base-product">
                        <div class="card-body">
                            <h5 class="card-title">
                                Pricing
                            </h5>
                            <div class="row gy-2">
                                <div class="col">
                                    <label class="form-label">Cost</label>
                                    <input type="number" class="form-control" step="0.01" name="cost"
                                        value="{{ $variant->cost }}">
                                </div>
                                <div class="col">
                                    <label class="form-label">MRP</label>
                                    <input type="number" class="form-control" step="0.01" name="mrp"
                                        value="{{ $variant->mrp }}">
                                </div>
                                <div class="col">
                                    <label class="form-label">Price</label>
                                    <input type="number" class="form-control" step="0.01" name="price"
                                        value="{{ $variant->price }}">
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="has_stock" value="1"
                                            {{ $variant->has_stock ? 'checked' : '' }}>
                                        <label class="form-check-label" for="flexCheckDefault">
                                            Check Stock
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 stock" {{ !$variant->has_stock ? ' style=display:none' : '' }}>
                                    <label class="form-label">Available Stock</label>
                                    <input type="number" class="form-control" name="stock"
                                        value="{{ $variant->stock }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card base-product">
                        <div class="card-body">
                            <h5 class="card-title">
                                About {{ $tnm }}
                            </h5>
                            <div class="row gy-2">
                                <div class="col-6">
                                    <label class="form-label">SKU (Stock Keeping Unit)</label>
                                    <input type="text" class="form-control" name="sku"
                                        value="{{ $variant->sku }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Barcode (ISBN, UPC, GTIN, etc.)</label>
                                    <input type="text" class="form-control" name="barcode"
                                        value="{{ $variant->barcode }}">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Color</label>
                                    <select name="color_id" class="form-control select2-color rounded-0"
                                        data-placeholder="Choose one color">
                                        @foreach ($colors as $color)
                                            <option value="{{ $color->id }}"
                                                {{ $color->id == $variant->color_id ? 'selected' : '' }}>
                                                {{ $color->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Size</label>
                                    <select name="size_id" class="form-control select2-size rounded-0"
                                        data-placeholder="Choose one size">
                                        @foreach ($sizes as $size)
                                            <option value="{{ $size->id }}"
                                                {{ $size->id == $variant->size_id ? 'selected' : '' }}>
                                                {{ $size->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Material</label>
                                    <select name="material_id" class="form-control select2-material rounded-0"
                                        data-placeholder="Choose one material">
                                        @foreach ($materials as $material)
                                            <option value="{{ $material->id }}"
                                                {{ $material->id == $variant->material_id ? 'selected' : '' }}>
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
                                    <input class="form-check-input" type="checkbox" name="has_shipping" value="1"
                                        {{ $variant->has_shipping ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexCheckDefault">
                                        Shipping
                                    </label>
                                </div>
                            </h5>
                            <div class="row gy-2 shipping" {{ !$variant->has_shipping ? 'style=display:none' : '' }}>
                                <div class="col">
                                    <label class="form-label">Breadth (in cm)</label>
                                    <input type="number" class="form-control" name="breadth"
                                        value="{{ $variant->breadth }}">
                                </div>
                                <div class="col">
                                    <label class="form-label">Weight (in cm)</label>
                                    <input type="number" class="form-control" name="weight"
                                        value="{{ $variant->weight }}">
                                </div>
                                <div class="col">
                                    <label class="form-label">Height (in cm)</label>
                                    <input type="number" class="form-control" name="height"
                                        value="{{ $variant->height }}">
                                </div>
                                <div class="col">
                                    <label class="form-label">Weight (in Kg)</label>
                                    <input type="number" class="form-control" name="weight"
                                        value="{{ $variant->weight }}" step="0.01">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="has_faqs" value="1"
                                        {{ $variant->has_faqs ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        F.A.Qs
                                    </label>
                                    <button class="btn btn-info btn-sm add-faq float-end" type="button"><i
                                            class="bi bi-plus"></i> Add</button>
                                </div>
                            </h5>
                            <ul class="list-sortable faqs" id="faqs"
                                {{ !$variant->has_faqs ? 'style="display:none' : '' }}>
                                @if ($variant->faqs->count())
                                    @foreach ($variant->faqs as $faq)
                                        <li class="box mb-3">
                                            <div class="row gx-0">
                                                <div class="col-1"> <a onclick="return false;"
                                                        class="btn btn-outline-dark btn-sm rounded-0"><i
                                                            class="bi bi-grip-vertical"></i></a> </div>
                                                <div class="col-10">
                                                    <div class="row">
                                                        <div class="col-12"> <label class="form-label">Questions </label>
                                                            <input type="text" name="questions[]"
                                                                class="form-control"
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
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="has_youtube_videos"
                                        value="1" {{ $variant->has_youtube_videos ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        Youtube Videos
                                    </label>
                                    <button class="btn btn-info btn-sm add-youtube-video float-end" type="button"><i
                                            class="bi bi-plus"></i> Add</button>
                                </div>
                            </h5>
                            <ul class="list-sortable" id="youtube-videos"
                                {{ !$variant->has_youtube_videos ? ' style=display:none' : '' }}>
                                @if ($variant->youtubeVideos->count())
                                    @foreach ($variant->youtubeVideos as $youtubeVideo)
                                        <li>
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend"> <i
                                                                class="bi bi-grip-vertical input-group-text"></i>
                                                        </div>
                                                        <input type="url" name="youtube_videos[]"
                                                            class="form-control"
                                                            value="{{ $youtubeVideo->url }}">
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
        @php
            $preloaded = [];
        @endphp
        @if ($variant->getMedia('images')->count())
            @foreach ($variant->getMedia('images') as $image)
                @php
                    $preloaded[] = ['id' => $image->id, 'src' => $image->getUrl()];
                @endphp
            @endforeach
        @endif
        $('#images').imageUploader({
            preloaded: @json($preloaded),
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
        var deleteImageIds = [];
        $(".delete-image").on("click", function() {
            deleteImageIds.push($(this).siblings('input').val());
        });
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

                formdata.append("id", {{ $variant->id }});
                for (let i = 0; i < deleteImageIds.length; i++)
                    formdata.append("delete_image_ids[]", deleteImageIds[i]);

                @stack('get-text-area')

                $.ajax({
                    url: "{{ route($rnm . '.variants.store', $id) }}",
                    type: 'POST',
                    data: formdata,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $(ajaxMessage).html(
                            '<div class="alert alert-info"><i class="fa fa-refresh fa-spin"></i> Please wait... </div>'
                        );
                    },
                    success: function(res) {
                        $(ajaxMessage).html('<div class="alert alert-success">' + res.message +
                            '</div>');
                        setTimeout(function() {
                            window.location.href =
                                "{{ route($rnm . '.edit', $id) }}";
                        }, 1000);
                    },
                    complete: function() {
                        $(this).find('[type=submit]').removeAttr('disabled');
                        setTimeout(function() {
                            $(ajaxMessage).html('');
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

                        $(ajaxMessage).html('<div class="alert alert-danger">' + response +
                            '</div>');
                    }
                });
                return false;
            }
        });
    </script>
@endpush
