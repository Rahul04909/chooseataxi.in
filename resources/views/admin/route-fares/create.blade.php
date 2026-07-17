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
                                    <div class="form-check float-end">
                                        <input class="form-check-input" type="checkbox" value="1" name="match">
                                        <label class="form-check-label" for="match">
                                            Match
                                        </label>
                                    </div>
                                    <label class="form-label">Pick up locations (With comma saperate)</label>
                                    <input type="text" class="form-control" name="pickup" value="">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Drop locations (With comma saperate)</label>
                                    <input type="text" class="form-control" name="drop" value="">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Fare Adjust (In %)</label>
                                    <input type="number" class="form-control" name="fare" value="">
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
                                    <div class="col">
                                        <b>Api Extra per Km (Rs.)</b>
                                    </div>
                                    <div class="col">
                                        <b>Api Compare at price (Rs.)</b>
                                    </div>
                                    <div class="col">
                                        <b>Api Price (Rs.)</b>
                                    </div>
                                </div>
                                <ul class="list-sortable" id="option-attributes">
                                    @foreach ($products as $index => $product)
                                        <li class="mb-3">
                                            <div class="row g-0">
                                                <div class="col-12">
                                                    <span class="badge bg-success">Cabs:</span>
                                                    {{ implode(', ', $product->collections->pluck('name')->toArray()) }}
                                                </div>
                                                <div class="col bg-dark-light">

                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <i class="bi bi-grip-vertical input-group-text"></i>
                                                        </div>
                                                        <input type="hidden" name="product_id[]"
                                                            value="{{ $product->id }}">
                                                        <input type="text" class="form-control rounded-0"
                                                            value="{{ $product->name }}" readonly>
                                                    </div>
                                                    <p> {{ implode(', ', $product->collections->pluck('name')->toArray()) }}
                                                    </p>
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

                                                <div class="col">
                                                    <input type="number" name="api_extra_per_km[]"
                                                        class="form-control rounded-0" value="">
                                                </div>
                                                <div class="col">
                                                    <input type="number" name="api_compare_at_price[]"
                                                        class="form-control rounded-0" value="">
                                                </div>
                                                <div class="col">
                                                    <input type="number" name="api_price[]"
                                                        class="form-control rounded-0" value="">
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
