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
                                    <div class="form-check float-end">
                                        <input class="form-check-input" type="checkbox" value="1"
                                            {{ $routeFare->match ? 'checked' : '' }} name="match">
                                        <label class="form-check-label" for="match">
                                            Match
                                        </label>
                                    </div>
                                    <label class="form-label">Pick up locations (With comma saperate)</label>
                                    <input type="text" class="form-control" name="pickup"
                                        value="{{ $routeFare->pickup }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Drop locations (With comma saperate)</label>
                                    <input type="text" class="form-control" name="drop"
                                        value="{{ $routeFare->drop }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Fare Adjust (In %)</label>
                                    <input type="number" class="form-control" name="fare"
                                        value="{{ $routeFare->fare }}">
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
                                        <option value="Included" {{ $routeFare->toll == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded" {{ $routeFare->toll == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Tax</label>
                                    <select name="tax" class="form-control">
                                        <option value="Included" {{ $routeFare->tax == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded" {{ $routeFare->tax == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Night charges</label>
                                    <select name="night_charges" class="form-control">
                                        <option value="Included"
                                            {{ $routeFare->night_charges == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded"
                                            {{ $routeFare->night_charges == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Driver allowance</label>
                                    <select name="driver_allowance" class="form-control">
                                        <option value="Included"
                                            {{ $routeFare->driver_allowance == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded"
                                            {{ $routeFare->driver_allowance == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Parking</label>
                                    <select name="parking" class="form-control">
                                        <option value="Included" {{ $routeFare->parking == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded" {{ $routeFare->parking == 'Excluded' ? 'selected' : '' }}>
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
                                        <option value="Active" {{ $routeFare->status == 'Active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="Inactive" {{ $routeFare->status == 'Inactive' ? 'selected' : '' }}>
                                            Inactive</option>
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
                        @if (Route::has($rnm . '.media'))
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Image</div>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    @if ($routeFare->image)
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $routeFare->id }}" data-media="image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2" src="{{ $routeFare->image }}"
                                                alt="">
                                        </div>
                                    @endif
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
                                                        class="form-control rounded-0"
                                                        value="{{ $product->extra_per_km }}">
                                                </div>
                                                <div class="col">
                                                    <input type="number" name="compare_at_price[]"
                                                        class="form-control rounded-0"
                                                        value="{{ $product->compare_at_price }}">
                                                </div>
                                                <div class="col">
                                                    <input type="number" name="price[]" class="form-control rounded-0"
                                                        value="{{ $product->price }}">
                                                </div>

                                                <div class="col">
                                                    <input type="number" name="api_extra_per_km[]"
                                                        class="form-control rounded-0"
                                                        value="{{ $product->api_extra_per_km }}">
                                                </div>
                                                <div class="col">
                                                    <input type="number" name="api_compare_at_price[]"
                                                        class="form-control rounded-0"
                                                        value="{{ $product->api_compare_at_price }}">
                                                </div>
                                                <div class="col">
                                                    <input type="number" name="api_price[]"
                                                        class="form-control rounded-0" value="{{ $product->api_price }}">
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
    @stack('media-script')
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

                formdata.append("id", {{ $routeFare->id }});
                @stack('get-text-area')

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
