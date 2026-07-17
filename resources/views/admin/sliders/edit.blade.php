@extends('admin.layouts.app', [
    'title' => 'Edit ' . $tnm,
    'header' => true,
    'aside' => true,
])
@section('content')
    <main id="main" class="main">
        <form class="section dashboard" id="ajax-form">
            <div class="row">
                @include('admin.components.title-bar', [
                    'name' => 'Edit ' . $tnm,
                    'routeName' => $rnm,
                    'submit' => true,
                ])
                @stack('title-bar-form')
                <div class="col-12 col-sm-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="row gy-2">
                                <div class="col-12">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" value="{{ $slider->name }}">
                                </div>
                                <div class="col-12">
                                    @php
                                        $appUrl = config('app.url');
                                        switch ($slider->redirect) {
                                            case 'Collection':
                                                $appUrl .= '/collections/' . @$slider->collection->slug;
                                                break;
                                            case 'Product':
                                                $appUrl .= '/products/' . @$slider->product->slug;
                                                break;

                                            default:
                                                $appUrl = $slider->url;
                                                break;
                                        }
                                    @endphp
                                    <label class="form-label">URL <b><a href="{{ $appUrl }}"
                                                target="new">({{ $appUrl }})</a></b></label>
                                    <input type="text" class="form-control" name="slug" value="{{ $slider->slug }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Tag Line</label>
                                    <input type="text" class="form-control" name="tag_line"
                                        value="{{ $slider->tag_line }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3">{{ $slider->description }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Redirect to</label>
                                    <select name="redirect" class="form-control">
                                        <option value="Collection"
                                            {{ $slider->redirect == 'Collection' ? 'selected' : '' }}>
                                            Collection</option>
                                        <option value="Product" {{ $slider->redirect == 'Product' ? 'selected' : '' }}>
                                            Product
                                        </option>
                                        <option value="URL" {{ $slider->redirect == 'URL' ? 'selected' : '' }}>URL
                                        </option>
                                        <option value="None" {{ $slider->redirect == 'None' ? 'selected' : '' }}>None
                                        </option>
                                    </select>
                                </div>

                                <div class="col-12 collections"
                                    style="display: {{ $slider->redirect == 'Collection' ? 'block' : 'none' }}">
                                    <label class="form-label">Collection</label>
                                    <select name="collection_id" class="form-control select2 rounded-0 select2-collection"
                                        data-placeholder="Choose one Collection">
                                        @foreach ($collections as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $slider->collection_id == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}</option>
                                            @foreach ($item->subCollections as $subItem)
                                                <option value="{{ $subItem->id }}"
                                                    {{ $slider->collection_id == $subItem->id ? 'selected' : '' }}>-
                                                    {{ $subItem->name }}
                                                </option>
                                            @endforeach
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 products"
                                    style="display: {{ $slider->redirect == 'Product' ? 'block' : 'none' }}">
                                    <label class="form-label">Product</label>
                                    <select name="product_id" class="form-control select2 rounded-0 select2-product"
                                        data-placeholder="Choose one Collection">
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}"
                                                {{ $slider->product_id == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 url"
                                    style="display: {{ $slider->redirect == 'URL' ? 'block' : 'none' }}">
                                    <label class="form-label">URL</label>
                                    <input type="url" class="form-control" name="url" value="{{ $slider->url }}">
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
                                        <option value="Active" {{ $slider->status == 'Active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="Inactive" {{ $slider->status == 'Inactive' ? 'selected' : '' }}>
                                            Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Type
                                </h5>
                                <div>
                                    <select name="type" class="form-control">
                                        <option value="Slider" {{ $slider->type == 'Slider' ? 'selected' : '' }}>
                                            Slider
                                        </option>
                                        <option value="Partner App" {{ $slider->type == 'Partner App' ? 'selected' : '' }}>
                                            Partner App</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        @if (Route::has($rnm . '.media'))
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Phone Image</div>
                                    <input type="file" name="sm_image" class="form-control" accept="image/*">
                                    @if ($slider->getImage('sm_image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $slider->id }}" data-media="sm_image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $slider->getImage('sm_image', 'x200') }}" alt="">
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Desktop Image</div>
                                    <input type="file" name="md_image" class="form-control" accept="image/*">
                                    @if ($slider->getImage('md_image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $slider->id }}" data-media="md_image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $slider->getImage('md_image', 'x200') }}" alt="">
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
    <script>
        $('[name="redirect"]').on("change", function() {
            $(".collections, .products, .url").hide();
            switch ($(this).val()) {
                case 'Collection':
                    $(".collections").show();
                    break;
                case 'Product':
                    $(".products").show();
                    break;
                case 'URL':
                    $(".url").show();
                    break;
                default:
                    break;
            }
        });
        @if (!$slider->collection_id)
            $(".select2-collection").val('').trigger('change');
        @endif
        @if (!$slider->product_id)
            $(".select2-product").val('').trigger('change');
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

                formdata.append("id", {{ $slider->id }});
                @stack('get-text-area')

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
