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
                                    <input type="text" class="form-control" name="name" value="{{ $package->name }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Tag Line</label>
                                    <input type="text" class="form-control" name="tag_line"
                                        value="{{ $package->tag_line }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Pickup</label>
                                    <input type="text" name="pickup" class="form-control"
                                        value="{{ $package->pickup }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Drop</label>
                                    <input type="text" name="drop" class="form-control" value="{{ $package->drop }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Total kms</label>
                                    <input type="number" class="form-control" name="total_kms"
                                        value="{{ $package->total_kms }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Total hours</label>
                                    <input type="number" class="form-control" name="total_hours"
                                        value="{{ $package->total_hours }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3">{{ $package->description }}</textarea>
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
                                        <option value="Included" {{ $package->toll == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded" {{ $package->toll == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Tax</label>
                                    <select name="tax" class="form-control">
                                        <option value="Included" {{ $package->tax == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded" {{ $package->tax == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Night charges</label>
                                    <select name="night_charges" class="form-control">
                                        <option value="Included"
                                            {{ $package->night_charges == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded"
                                            {{ $package->night_charges == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Driver allowance</label>
                                    <select name="driver_allowance" class="form-control">
                                        <option value="Included"
                                            {{ $package->driver_allowance == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded"
                                            {{ $package->driver_allowance == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Parking</label>
                                    <select name="parking" class="form-control">
                                        <option value="Included" {{ $package->parking == 'Included' ? 'selected' : '' }}>
                                            Included
                                        </option>
                                        <option value="Excluded" {{ $package->parking == 'Excluded' ? 'selected' : '' }}>
                                            Excluded</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <div class="form-check">
                                    <label class="form-check-label">
                                        F.A.Qs
                                    </label>
                                    <button class="btn btn-info btn-sm add-faq float-end" type="button"><i
                                            class="bi bi-plus"></i> Add</button>
                                </div>
                            </h5>
                            <ul class="list-sortable faqs" id="faqs">
                                @if ($package->faqs->count())
                                    @foreach ($package->faqs as $faq)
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
                            <div class="card-title">Set routes</div>
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label">Cab from {{ $package->pickup_city }}</label>
                                    <select name="source_ids[]" multiple class="form-control select21 rounded-0"
                                        data-placeholder="Select routes">
                                        @foreach ($packages as $route)
                                            <option value="{{ $route->id }}"
                                                {{ in_array($route->id, $sourceIds) ? 'selected' : '' }}>
                                                {{ $route->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Cab to {{ $package->pickup_city }}</label>
                                    <select name="stc_ids[]" multiple class="form-control select22 rounded-0"
                                        data-placeholder="Select routes">
                                        @foreach ($packages as $route)
                                            <option value="{{ $route->id }}"
                                                {{ in_array($route->id, $sourceTopCitiesIds) ? 'selected' : '' }}>
                                                {{ $route->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Cab from {{ $package->drop_city }}</label>
                                    <select name="dtc_ids[]" multiple class="form-control select26 rounded-0"
                                        data-placeholder="Select routes">
                                        @foreach ($packages as $route)
                                            <option value="{{ $route->id }}"
                                                {{ in_array($route->id, $destinationTopCitiesIds) ? 'selected' : '' }}>
                                                {{ $route->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Cab to {{ $package->drop_city }}</label>
                                    <select name="destination_ids[]" multiple class="form-control select25 rounded-0"
                                        data-placeholder="Select routes">
                                        @foreach ($packages as $route)
                                            <option value="{{ $route->id }}"
                                                {{ in_array($route->id, $destinationIds) ? 'selected' : '' }}>
                                                {{ $route->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Nearby cities in {{ $package->pickup_city }}</label>
                                    <select name="snc_ids[]" multiple class="form-control select23 rounded-0"
                                        data-placeholder="Select routes">
                                        @foreach ($packages as $route)
                                            <option value="{{ $route->id }}"
                                                {{ in_array($route->id, $sourceNearbyCitiesIds) ? 'selected' : '' }}>
                                                {{ $route->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Nearby cities in {{ $package->drop_city }}</label>
                                    <select name="dnc_ids[]" multiple class="form-control select27 rounded-0"
                                        data-placeholder="Select routes">
                                        @foreach ($packages as $route)
                                            <option value="{{ $route->id }}"
                                                {{ in_array($route->id, $destinationNearbyCitiesIds) ? 'selected' : '' }}>
                                                {{ $route->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Airport Taxi services</label>
                                    <select name="sa_ids[]" multiple class="form-control select24 rounded-0"
                                        data-placeholder="Select routes">
                                        @foreach ($packages as $route)
                                            <option value="{{ $route->id }}"
                                                {{ in_array($route->id, $sourceAirportIds) ? 'selected' : '' }}>
                                                {{ $route->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- <div class="col-12">
                                    <label class="form-label">Airport taxi for {{ $package->drop_city }}</label>
                                    <select name="da_ids[]" multiple class="form-control select28 rounded-0"
                                        data-placeholder="Select routes">
                                        @foreach ($packages as $route)
                                            <option value="{{ $route->id }}"
                                                {{ in_array($route->id, $destinationAirportIds) ? 'selected' : '' }}>
                                                {{ $route->name }}</option>
                                        @endforeach
                                    </select>
                                </div> --}}
                                <div class="col-12">
                                    <label class="form-label">Top 50 cities</label>
                                    <select name="top_ids[]" multiple class="form-control select29 rounded-0"
                                        data-placeholder="Select routes">
                                        @foreach ($packages as $route)
                                            <option value="{{ $route->id }}"
                                                {{ in_array($route->id, $topIds) ? 'selected' : '' }}>
                                                {{ $route->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Meta Tags (SEO)</div>
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label">Meta Title</label>
                                    <input type="text" name="meta_title" class="form-control"
                                        value="{{ $package->meta_title }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Keywords</label>
                                    <textarea class="form-control" name="meta_keywords" rows="2">{{ $package->meta_keywords }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Description</label>
                                    <textarea class="form-control" name="meta_description" rows="3">{{ $package->meta_description }}</textarea>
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
                                    <a href="{{ config('app.url') . '/destinations/' . $package->slug . '?preview=' . config('company.preview') }}"
                                        class="float-end btn btn-warning btn-sm" target="_blank">Preview</a>
                                </h5>
                                <div>
                                    <select name="status" class="form-control">
                                        <option value="Active" {{ $package->status == 'Active' ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="Inactive" {{ $package->status == 'Inactive' ? 'selected' : '' }}>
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
                                    @if ($package->getImage('image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $package->id }}" data-media="image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $package->getImage('image', 'x200') }}" alt="">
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
        $('.select21').select2({
            theme: 'bootstrap-5',
            allowClear: true,
        });
        $('.select22').select2({
            theme: 'bootstrap-5',
            allowClear: true,
        });
        $('.select23').select2({
            theme: 'bootstrap-5',
            allowClear: true,
        });
        $('.select24').select2({
            theme: 'bootstrap-5',
            allowClear: true,
        });
        $('.select25').select2({
            theme: 'bootstrap-5',
            allowClear: true,
        });
        $('.select26').select2({
            theme: 'bootstrap-5',
            allowClear: true,
        });
        $('.select27').select2({
            theme: 'bootstrap-5',
            allowClear: true,
        });
        $('.select28').select2({
            theme: 'bootstrap-5',
            allowClear: true,
        });
        $('.select29').select2({
            theme: 'bootstrap-5',
            allowClear: true,
        });
        $('.select210').select2({
            theme: 'bootstrap-5',
            allowClear: true,
        });
        $('.select211').select2({
            theme: 'bootstrap-5',
            allowClear: true,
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

                formdata.append("id", {{ $package->id }});
                @stack('get-text-area')

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
