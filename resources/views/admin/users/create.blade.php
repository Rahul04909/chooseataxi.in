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
                                <div class="col-12">
                                    <label class="form-label">Wallet</label>
                                    <input type="number" class="form-control" name="wallet" value="">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Aadhar card number</label>
                                    <input type="text" class="form-control" name="aadhar_card_number" value="">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Driving license number</label>
                                    <input type="text" class="form-control" name="driving_license_number" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($roles->count())
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Roles
                                </h5>
                                <div class="col-12">
                                    <select name="role_ids[]" multiple class="form-control select2 rounded-0"
                                        data-placeholder="Choose roles">
                                        @foreach ($roles as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->display_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif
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
                                    Partner Verify
                                </h5>
                                <div>
                                    <select name="locked" class="form-control">
                                        <option value="Yes">Yes
                                        </option>
                                        <option value="No" selected>
                                            No</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Verify
                                </h5>
                                <div>
                                    <select name="verify" class="form-control">
                                        <option value="Yes">Yes
                                        </option>
                                        <option value="No">
                                            No</option>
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
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Aadhar Image Front</div>
                                    <input type="file" name="aadhar_card_image" class="form-control" accept="image/*">

                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Aadhar Image Back</div>
                                    <input type="file" name="aadhar_card_image2" class="form-control" accept="image/*">

                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Driving License Photo</div>
                                    <input type="file" name="driving_license_image" class="form-control"
                                        accept="image/*">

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
                status: "*Please select status",
            },
            submitHandler: function(form) {

                $(this).find('[type=submit]').attr('disabled', '');

                let formdata = new FormData(form);

                @stack('call-ajax')

                return false;
            }
        });
    </script>
@endpush
