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
                                    <input type="text" class="form-control" name="name" value="{{ $vendor->name }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Phone</label>
                                    <input type="number" class="form-control" name="phone" value="{{ $vendor->phone }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" value="{{ $vendor->email }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Business
                            </h5>
                            <div class="row gy-2">
                                <div class="col-12">
                                    <label class="form-label">Business Name</label>
                                    <input type="text" class="form-control" name="business_name"
                                        value="{{ @$vendor->business->name }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" name="address"
                                        value="{{ @$vendor->business->address }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" name="city"
                                        value="{{ @$vendor->business->city }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Pincode</label>
                                    <input type="number" class="form-control" name="pin_code"
                                        value="{{ @$vendor->business->pin_code }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Country</label>
                                    <select name="country_id" class="form-control select2 rounded-0"
                                        data-placeholder="Choose one brand">
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}"
                                                {{ $country->id == @$vendor->business->country_id ? 'selected' : '' }}>
                                                {{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">State</label>
                                    <select name="state_id" class="form-control select2 rounded-0"
                                        data-placeholder="Choose one brand">
                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}"
                                                {{ $state->id == @$vendor->business->state_id ? 'selected' : '' }}>
                                                {{ $state->name }}</option>
                                        @endforeach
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
                                        <option value="Active" {{ $vendor->status == 'Active' ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="Inactive" {{ $vendor->status == 'Inactive' ? 'selected' : '' }}>
                                            Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @if (Route::has($rnm . '.media'))
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Image</div>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    @if ($vendor->getImage('image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $vendor->id }}" data-media="image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $vendor->getImage('image', 'x200') }}" alt="">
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
    @stack('select2')
    <script>
        $("#ajax-form").validate({
            rules: {
                name: {
                    required: true,
                },
                email: {
                    required: true,
                    email: true,
                },
                phone: {
                    required: true,
                },
                business_name: {
                    required: true,
                },
                address: {
                    required: true,
                },
                city: {
                    required: true,
                },
                state_id: {
                    required: true,
                },
                country_id: {
                    required: true,
                },
                pin_code: {
                    required: true,
                },
                status: {
                    required: true,
                },
            },
            messages: {
                name: "*Please enter name",
                email: {
                    required: "Please registered email id",
                    email: "Please enter valid email id",
                },
                phone: "Please enter phone number",
                business_name: "*Please enter business name",
                address: "*Please enter address",
                city: "*Please enter city",
                state: "*Please select a state",
                country: "*Please select a country",
                pin_code: "*Please enter pin code",
                status: "*Please select status",
            },
            submitHandler: function(form) {

                $(this).find('[type=submit]').attr('disabled', '');

                let formdata = new FormData(form);

                formdata.append("id", {{ $vendor->id }});

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
