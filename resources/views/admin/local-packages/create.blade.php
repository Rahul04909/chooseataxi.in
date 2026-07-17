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
                                <div class="col-6">
                                    <label class="form-label">Pickup</label>
                                    <input type="text" name="pickup" class="form-control" value="">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Drop</label>
                                    <input type="text" name="drop" class="form-control" value="">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Total kms</label>
                                    <input type="number" class="form-control" name="total_kms" value="">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Total hours</label>
                                    <input type="number" class="form-control" name="total_hours" value="">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3"></textarea>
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
                            </div>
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
                                        <option value="Active">Active</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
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
                        @if ($collections->count())
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        Collections
                                    </h5>
                                    <div class="col-12">
                                        <select name="collection_ids[]" multiple class="form-control select2 rounded-0"
                                            data-placeholder="Choose collections">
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
                        @if (Route::has($rnm . '.media'))
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Image</div>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-12 mt-4">
                    @if ($products->count())
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <div class="card-title">Set Car Pricing</div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <b>Car Name</b>
                                    </div>
                                    <div class="col">
                                        <b>Extra per Km (Rs.)</b>
                                    </div>
                                    <div class="col">
                                        <b>Compare at price (Rs.)</b>
                                    </div>
                                    <div class="col">
                                        <b>Price (Rs.)</b>
                                    </div>
                                </div>
                                <ul class="list-sortable" id="option-attributes">
                                    @foreach ($products as $index => $product)
                                        <li>
                                            <div class="row g-0">
                                                <div class="col">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <i class="bi bi-grip-vertical input-group-text"></i>
                                                        </div>
                                                        <input type="hidden" name="product_id[]"
                                                            value="{{ $product->id }}">
                                                        <input type="text" class="form-control rounded-0"
                                                            value="{{ $product->name }}" readonly>
                                                    </div>

                                                </div>
                                                <div class="col">
                                                    <input type="number" name="extra_per_km[]"
                                                        class="form-control rounded-0" value="">
                                                </div>
                                                <div class="col">
                                                    <input type="number" name="compare_at_price[]"
                                                        class="form-control rounded-0" value="">
                                                </div>
                                                <div class="col">
                                                    <input type="number" name="price[]" class="form-control rounded-0"
                                                        value="">
                                                </div>

                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </form>
    </main>
@endsection

@push('script')
    @stack('text-area')
    @stack('select2')
    <script>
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
