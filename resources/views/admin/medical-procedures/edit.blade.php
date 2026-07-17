@php
    $preloaded = [];
@endphp
@if ($medicalProcedure->getMedia('images')->count())
    @foreach ($medicalProcedure->getMedia('images') as $image)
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
                                        value="{{ $medicalProcedure->article_no }}">
                                </div> --}}
                                <div class="col-12">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name"
                                        value="{{ $medicalProcedure->name }}">
                                </div>
                                <div class="col-12">
                                    @php
                                        $appUrl = config('app.url') . '/products/' . $medicalProcedure->slug;
                                    @endphp
                                    <label class="form-label">URL <b><a href="{{ $appUrl }}"
                                                target="new">({{ $appUrl }})</a></b></label>
                                    <input type="text" class="form-control" name="slug"
                                        value="{{ $medicalProcedure->slug }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Tag Line</label>
                                    <input type="text" class="form-control" name="tag_line"
                                        value="{{ $medicalProcedure->tag_line }}">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3">{{ $medicalProcedure->description }}</textarea>
                                </div>

                            </div>
                        </div>
                    </div>


                    {{-- <div class="card base-product" {{ $medicalProcedure->has_variants ? 'style=display: none' : '' }}>
                        <div class="card-body">
                            <h5 class="card-title">
                                Pricing
                            </h5>
                            <div class="row gy-2">
                                <div class="col">
                                    <label class="form-label">Cost</label>
                                    <input type="number" class="form-control" step="0.01" name="cost"
                                        value="{{ $medicalProcedure->cost }}">
                                </div>
                                <div class="col">
                                    <label class="form-label">MRP</label>
                                    <input type="text" class="form-control" name="mrp" value="{{ $medicalProcedure->mrp }}">
                                </div>
                                <div class="col">
                                    <label class="form-label">Price</label>
                                    <input type="text" class="form-control" name="price" value="{{ $medicalProcedure->price }}">
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="has_stock" value="1"
                                            {{ $medicalProcedure->has_stock ? 'checked' : '' }}>
                                        <label class="form-check-label" for="flexCheckDefault">
                                            Check Stock
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 stock" {{ !$medicalProcedure->has_stock ? ' style=display:none' : '' }}>
                                    <label class="form-label">Available Stock</label>
                                    <input type="number" class="form-control" name="stock"
                                        value="{{ $medicalProcedure->stock }}">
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
                                            <option value="{{ $item->id }}"
                                                {{ in_array($item->id, $userIds) ? 'selected' : '' }}>
                                                {{ $item->name }}</option>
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
                                            <option value="{{ $item->id }}"
                                                {{ in_array($item->id, $similarProductIds) ? 'selected' : '' }}>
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
                                            <option value="{{ $item->id }}"
                                                {{ in_array($item->id, $medicalProcedureIds) ? 'selected' : '' }}>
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
                                            <option value="{{ $item->id }}"
                                                {{ in_array($item->id, $healthCheckupIds) ? 'selected' : '' }}>
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif
                    {{-- <div class="card base-product" {{ $medicalProcedure->has_variants ? 'style=display: none' : '' }}>
                        <div class="card-body">
                            <h5 class="card-title">
                                About {{ $tnm }}
                            </h5>
                            <div class="row gy-2">
                                <div class="col-6">
                                    <label class="form-label">SKU (Stock Keeping Unit)</label>
                                    <input type="text" class="form-control" name="sku" value="{{ $medicalProcedure->sku }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Barcode (ISBN, UPC, GTIN, etc.)</label>
                                    <input type="text" class="form-control" name="barcode"
                                        value="{{ $medicalProcedure->barcode }}">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Color</label>
                                    <select name="color_id" class="form-control select2-color rounded-0"
                                        data-placeholder="Choose one color">
                                        @foreach ($colors as $color)
                                            <option value="{{ $color->id }}"
                                                {{ $color->id == $medicalProcedure->color_id ? 'selected' : '' }}>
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
                                                {{ $size->id == $medicalProcedure->size_id ? 'selected' : '' }}>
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
                                                {{ $material->id == $medicalProcedure->material_id ? 'selected' : '' }}>
                                                {{ $material->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if (Route::has('products.variants.create') && Route::has('products.variants.edit'))
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="has_variants" value="1"
                                            {{ $medicalProcedure->has_variants ? 'checked' : '' }}>
                                        <label class="form-check-label" for="flexCheckDefault">
                                            Multiple Options
                                        </label>
                                    </div>
                                    <a class="btn btn-info btn-sm float-end"
                                        href="{{ route('products.variants.create', $medicalProcedure->id) }}"><i
                                            class="bi bi-plus"></i>
                                        Add</a>
                                </h5>
                                <p>This {{ $tnm }} has multiple options like Sizes, Colors, Materials.</p>
                            </div>
                        </div>
                        <div class="card variant-list" {{ !$medicalProcedure->has_variants ? 'style=display: none' : '' }}>
                            <div class="card-body">
                                <h5 class="card-title">
                                    Variants
                                </h5>
                                @if ($medicalProcedure->variants->count())
                                    <ul class="list-sortable" id="variants"
                                        {{ $medicalProcedure->has_variants ? ' style=display:block' : '' }}>
                                        @foreach ($medicalProcedure->variants as $variant)
                                            <input type="hidden" name="variant_ids[]" class="form-control"
                                                value="{{ $variant->id }}">
                                            <li>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend"> <i
                                                                    class="bi bi-grip-vertical input-group-text"></i>
                                                            </div>
                                                            <input type="text" class="form-control"
                                                                value="{{ $variant->name }}">
                                                            <div class="input-group-append">
                                                                <a href="{{ route($rnm . '.variants.edit', ['id' => $medicalProcedure->id, 'variantId' => $variant->id]) }}"
                                                                    class="btn btn-info rounded-0" type="button"
                                                                    fdprocessedid="3m3lci"><i
                                                                        class="bi bi-pencil"></i></a>

                                                                <button class="btn btn-danger remove-variant  rounded-0"
                                                                    type="button" fdprocessedid="3m3lci"><i
                                                                        class="bi bi-trash"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="has_timer" value="1"
                                        {{ $medicalProcedure->has_timer ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexCheckDefault">
                                        Add deal timer
                                    </label>
                                </div>
                            </h5>
                            <div class="row gy-2 timer" {{ $medicalProcedure->has_timer ? 'style=display: none' : '' }}>
                                <div class="col-6">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" class="form-control" name="timer_start_date"
                                        value="{{ $medicalProcedure->timer_start_date }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Start Time</label>
                                    <input type="time" class="form-control" name="timer_start_time"
                                        value="{{ $medicalProcedure->timer_start_time }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">End Date</label>
                                    <input type="date" class="form-control" name="timer_end_date"
                                        value="{{ $medicalProcedure->timer_end_date }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">End Time</label>
                                    <input type="time" class="form-control" name="timer_end_time"
                                        value="{{ $medicalProcedure->timer_end_time }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="has_shipping" value="1"
                                        {{ $medicalProcedure->has_shipping ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexCheckDefault">
                                        Shipping
                                    </label>
                                </div>
                            </h5>
                            <div class="row gy-2 shipping" {{ !$medicalProcedure->has_shipping ? 'style=display:none' : '' }}>
                                <div class="col">
                                    <label class="form-label">Breadth (in cm)</label>
                                    <input type="number" class="form-control" name="breadth"
                                        value="{{ $medicalProcedure->breadth }}">
                                </div>
                                <div class="col">
                                    <label class="form-label">Weight (in cm)</label>
                                    <input type="number" class="form-control" name="weight"
                                        value="{{ $medicalProcedure->weight }}">
                                </div>
                                <div class="col">
                                    <label class="form-label">Height (in cm)</label>
                                    <input type="number" class="form-control" name="height"
                                        value="{{ $medicalProcedure->height }}">
                                </div>
                                <div class="col">
                                    <label class="form-label">Weight (in Kg)</label>
                                    <input type="number" class="form-control" name="weight"
                                        value="{{ $medicalProcedure->weight }}" step="0.01">
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="has_faqs" value="1"
                                        {{ $medicalProcedure->has_faqs ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        F.A.Qs
                                    </label>
                                    <button class="btn btn-info btn-sm add-faq float-end" type="button"><i
                                            class="bi bi-plus"></i> Add</button>
                                </div>
                            </h5>
                            <ul class="list-sortable faqs" id="faqs"
                                {{ !$medicalProcedure->has_faqs ? 'style="display:none' : '' }}>
                                @if ($medicalProcedure->faqs->count())
                                    @foreach ($medicalProcedure->faqs as $faq)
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
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="has_youtube_videos"
                                        value="1" {{ $medicalProcedure->has_youtube_videos ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        Youtube Videos
                                    </label>
                                    <button class="btn btn-info btn-sm add-youtube-video float-end" type="button"><i
                                            class="bi bi-plus"></i> Add</button>
                                </div>
                            </h5>
                            <ul class="list-sortable" id="youtube-videos"
                                {{ !$medicalProcedure->has_youtube_videos ? ' style=display:none' : '' }}>
                                @if ($medicalProcedure->youtubeVideos->count())
                                    @foreach ($medicalProcedure->youtubeVideos as $youtubeVideo)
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
                                        value="{{ $medicalProcedure->meta_title }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Keywords</label>
                                    <textarea class="form-control" name="meta_keywords" rows="2">{{ $medicalProcedure->meta_keywords }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Description</label>
                                    <textarea class="form-control" name="meta_description" rows="3">{{ $medicalProcedure->meta_description }}</textarea>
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
                                        <option value="Active"
                                            {{ $medicalProcedure->status == 'Active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="Inactive"
                                            {{ $medicalProcedure->status == 'Inactive' ? 'selected' : '' }}>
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
                                                <option value="{{ $tag->id }}"
                                                    {{ in_array($tag->id, $tagIds) ? 'selected' : '' }}>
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
                                                <option value="{{ $type->id }}"
                                                    {{ in_array($type->id, $typeIds) ? 'selected' : '' }}>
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
                                        <select name="brand_id" class="form-control select2-brand rounded-0"
                                            data-placeholder="Choose one brand">
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}"
                                                    {{ $brand->id == $medicalProcedure->brand_id ? 'selected' : '' }}>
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
                                                <option value="{{ $size->id }}"
                                                    {{ $size->id == $medicalProcedure->size_id ? 'selected' : '' }}>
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
                                    @if ($medicalProcedure->getImage('banner_image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $medicalProcedure->id }}" data-media="banner_image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $medicalProcedure->getImage('banner_image', 'x200') }}"
                                                alt="">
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
        @if (!$medicalProcedure->color_id)
            $(".select2-color").val('').trigger('change');
        @endif
        @if (!$medicalProcedure->size_id)
            $(".select2-size").val('').trigger('change');
        @endif
        @if (!$medicalProcedure->material_id)
            $(".select2-material").val('').trigger('change');
        @endif
        @if (!$medicalProcedure->brand_id)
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

                formdata.append("id", {{ $medicalProcedure->id }});

                @stack('image-uploader-asset')

                @stack('get-text-area')

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
