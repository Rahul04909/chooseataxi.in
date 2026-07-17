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
                                    <label class="form-label">Phone</label>
                                    <input type="number" class="form-control" name="phone">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email">
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($products->count())
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Treatments
                                </h5>
                                <div class="col-12">
                                    <select name="product_ids[]" multiple class="form-control select2 rounded-0"
                                        data-placeholder="Choose products">
                                        @foreach ($products as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Profession
                            </h5>
                            <div class="row gy-2">

                                <div class="col-6">
                                    <label class="form-label">Fee (in Rs.)</label>
                                    <input type="number" class="form-control" name="fee">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Gender</label>
                                    <select name="gender" class="form-control">
                                        <option value="Male">Male
                                        </option>
                                        <option value="Female">
                                            Female</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Speciality</label>
                                    <input type="text" class="form-control" name="speciality">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Education</label>
                                    <input type="text" class="form-control" name="education">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Availability</label>
                                    <input type="text" class="form-control" name="availability">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Experience</label>
                                    <input type="text" class="form-control" name="experience">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Languages</label>
                                    <input type="text" class="form-control" name="languages">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Contact email id</label>
                                    <input type="text" class="form-control" name="profession_email">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Contact phone no.</label>
                                    <input type="text" class="form-control" name="profession_phone">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">About</label>
                                    <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3"></textarea>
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
            </div>
        </form>
    </main>
@endsection

@push('script')
    @stack('select2')
    @stack('text-area')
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

                @stack('call-ajax')

                @stack('get-text-area')

                return false;
            }
        });
    </script>
@endpush
