@extends('admin.layouts.app', [
    'title' => 'Add new ' . $tnm,
    'header' => true,
    'aside' => true,
])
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
                                <div class="col-12">
                                    <label class="form-label">Redirect to</label>
                                    <select name="redirect" class="form-control">
                                        <option value="Collection">Collection</option>
                                        <option value="Product">Product</option>
                                        <option value="URL">URL</option>
                                        <option value="None">None</option>
                                    </select>
                                </div>

                                <div class="col-12 collections">
                                    <label class="form-label">Collection</label>
                                    <select name="collection_id" class="form-control select2 rounded-0"
                                        data-placeholder="Choose one Collection">
                                        @foreach ($collections as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->name }}</option>
                                            @foreach ($item->subCollections as $subItem)
                                                <option value="{{ $subItem->id }}">-
                                                    {{ $subItem->name }}
                                                </option>
                                            @endforeach
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 products" style="display:none">
                                    <label class="form-label">Product</label>
                                    <select name="product_id" class="form-control select2 rounded-0"
                                        data-placeholder="Choose one Collection">
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}">
                                                {{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 url" style="display:none">
                                    <label class="form-label">URL</label>
                                    <input type="url" class="form-control" name="url">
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
                                        <option value="Active">Active</option>
                                        <option value="Inactive">Inactive</option>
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
                                        <option value="Slider">
                                            Slider
                                        </option>
                                        <option value="Partner App">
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
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Desktop Image</div>
                                    <input type="file" name="md_image" class="form-control" accept="image/*">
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
