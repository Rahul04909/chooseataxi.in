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
                                    <label class="form-label">Client</label>
                                    <select name="user_id" class="form-control select2 rounded-0"
                                        data-placeholder="Choose one client">
                                        @foreach ($clients as $client)
                                            <option value="{{ $client->id }}">
                                                {{ $client->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Total cost (in Rs.)</label>
                                    <input type="number" class="form-control" name="total_cost">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Start date</label>
                                    <input type="date" class="form-control" name="start_date">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Delivery date</label>
                                    <input type="date" class="form-control" name="delivery_date">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Domain login details
                            </h5>
                            <div class="row gy-2">
                                <div class="col-12">
                                    <label class="form-label">Domain provider</label>
                                    <input type="text" class="form-control" name="domain">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Login url</label>
                                    <input type="url" class="form-control" name="domain_login">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Domain username</label>
                                    <input type="text" class="form-control" name="domain_username">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Domain password</label>
                                    <input type="text" class="form-control" name="domain_password">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Hosting login details
                            </h5>
                            <div class="row gy-2">
                                <div class="col-12">
                                    <label class="form-label">Hosting provider</label>
                                    <input type="text" class="form-control" name="hosting">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Login url</label>
                                    <input type="url" class="form-control" name="hosting_login">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Hosting username</label>
                                    <input type="text" class="form-control" name="hosting_username">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Hosting password</label>
                                    <input type="text" class="form-control" name="hosting_password">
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
    @stack('text-area')
    @stack('select2')
    <script>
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
