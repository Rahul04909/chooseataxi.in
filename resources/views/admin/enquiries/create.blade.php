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
                                    <label class="form-label">Subject</label>
                                    <input type="text" class="form-control" name="subject">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea id="textarea" class="form-control" name="message" placeholder="Description" rows="3"></textarea>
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
                                        <option value="Unassigned">
                                            Unassigned
                                        </option>
                                        <option value="Work in progress">
                                            Work in progress</option>
                                        <option value="Resolved">
                                            Resolved</option>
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
                                        <option value="Contact Us">
                                            Contact Us
                                        </option>
                                        <option value="Facebook Ads">
                                            Facebook Ads</option>
                                        <option value="Google Ads">
                                            Google Ads</option>
                                        <option value="Product">
                                            Product</option>
                                        <option value="Product">
                                            Collection</option>
                                        <option value="Collection">
                                            Product</option>
                                        <option value="Career">
                                            Career</option>
                                    </select>
                                </div>
                            </div>
                        </div>iv>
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

                @stack('get-text-area')

                @stack('call-ajax')

                return false;
            }
        });
    </script>
@endpush
