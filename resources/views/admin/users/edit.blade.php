@extends('admin.layouts.app', [
    'title' => 'Edit ' . $tnm,
    'header' => true,
    'aside' => true,
])
@section('content')
    <main id="main" class="main">
        <form class="section dashboard" id="ajax-form">
            <div class="row gy-3">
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
                                    <input type="text" class="form-control" name="name" value="{{ $user->name }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Phone</label>
                                    <input type="number" class="form-control" name="phone" value="{{ $user->phone }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" value="{{ $user->email }}">
                                </div>
                                <div class="col-12">
                                    <label for="yourPassword" class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" name="password" class="form-control shadow-none rounded-0"
                                            data-error=".password-error">
                                        <button class="btn btn-danger rounded-0" type="button" id="show-pass"><i
                                                class="bi bi-eye-slash"></i></button>

                                    </div>
                                    <div class="password-error"></div>
                                </div>
                                <div class="col-12 bg-warning">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label">Manage Balance</label>
                                            <div class="float-end">Wallet Balance is: <b
                                                    class="text-danger">{{ $user->wallet }}</b>
                                            </div>
                                            <input type="number" class="form-control" name="wallet" value="">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Comment</label>
                                            <textarea name="comment" class="form-control" rows="2"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Aadhar card number</label>
                                    <input type="text" class="form-control" name="aadhar_card_number"
                                        value="{{ $user->aadhar_card_number }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Driving license number</label>
                                    <input type="text" class="form-control" name="driving_license_number"
                                        value="{{ $user->driving_license_number }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($user->bankAccount)
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Bank Account and UPI Details
                                </h5>
                                <div class="col-12">
                                    <table class="table table-bordered table-sm">
                                        <tr>
                                            <th>Customer Name</th>
                                            <td>{{ $user->bankAccount->customer_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Bank Name</th>
                                            <td>{{ $user->bankAccount->bank_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Account No</th>
                                            <td>{{ $user->bankAccount->account_no }}</td>
                                        </tr>
                                        <tr>
                                            <th>IFSC</th>
                                            <td>{{ $user->bankAccount->ifsc_code }}</td>
                                        </tr>
                                        <tr>
                                            <th>Branch</th>
                                            <td>{{ $user->bankAccount->branch_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Bank Status</th>
                                            <td>{{ ucfirst($user->bankAccount->bank_account_status) }}</td>
                                        </tr>
                                        <tr>
                                            <th>UPI ID</th>
                                            <td>{{ $user->bankAccount->upi_id }}</td>
                                        </tr>
                                        <tr>
                                            <th>UPI Status</th>
                                            <td>{{ ucfirst($user->bankAccount->upi_status) }}</td>
                                        </tr>
                                    </table>

                                </div>
                            </div>
                        </div>
                    @endif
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
                                            <option value="{{ $item->id }}"
                                                {{ in_array($item->id, $roleIds) ? 'selected' : '' }}>
                                                {{ $item->display_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($drivers->count())
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Drivers
                                </h5>
                                <table class="table table-responsive">
                                    <tbody>
                                        @foreach ($drivers as $driver)
                                            <tr>
                                                <td width="20%">
                                                    <a href="{{ $driver->getImage('image') }}" target="_blank">
                                                        <img src="{{ $driver->getImage('image', 'x200') }}"
                                                            class="img-fluid rounded-2" alt="{{ $driver->name }}"></a>
                                                </td>
                                                <td>
                                                    <div>Name: <b>{{ $driver->name }}</b> </div>
                                                    <div>Email: <b>{{ $driver->email }}</b> </div>
                                                    <div>Phone: <b>{{ $driver->phone }}</b> </div>
                                                    <div>Status: <b>{{ $driver->status }}</b> </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                    @if ($user->cars->count())
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Vehicles
                                </h5>
                                <table class="table table-responsive">
                                    <tbody>
                                        @foreach ($user->cars as $car)
                                            <tr>
                                                <td width="15%">
                                                    <a href="{{ $car->getImage('front_image') }}" target="_blank">
                                                        <img src="{{ $car->getImage('front_image', 'x200') }}"
                                                            class="img-fluid rounded-2" alt="{{ $car->name }}"></a>
                                                </td>
                                                <td width="15%">
                                                    <a href="{{ $car->getImage('back_image') }}" target="_blank">
                                                        <img src="{{ $car->getImage('back_image', 'x200') }}"
                                                            class="img-fluid rounded-2" alt="{{ $car->name }}"></a>
                                                </td>
                                                <td width="15%">
                                                    <a href="{{ $car->getImage('insurance_image') }}" target="_blank">
                                                        <img src="{{ $car->getImage('insurance_image', 'x200') }}"
                                                            class="img-fluid rounded-2" alt="{{ $car->name }}"></a>
                                                </td>
                                                <td width="15%">
                                                    <a href="{{ $car->getImage('permit_image') }}" target="_blank">
                                                        <img src="{{ $car->getImage('permit_image', 'x200') }}"
                                                            class="img-fluid rounded-2" alt="{{ $car->name }}"></a>
                                                </td>
                                                <td>
                                                    <div>Name: <b>{{ $car->name }}</b> </div>
                                                    <div>Vehicle No: <b>{{ $car->vehicle_no }}</b>
                                                    </div>
                                                    <div>Insurance Expiry Date:
                                                        <b>{{ $car->insurance_expiry_date ? $car->insurance_expiry_date->format('j M, Y') : 'NA' }}</b>
                                                    </div>
                                                    <div>Total Seats: <b>{{ $car->total_seats }}</b>
                                                    </div>
                                                    @if ($car->model)
                                                        <div>Model: <b>{{ $car->model->name }}</b>
                                                        </div>
                                                    @endif
                                                    <div class="container-fluid">
                                                        <div class="row g-0">
                                                            <div class="col">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="product_active_{{ $car->id }}"
                                                                        data-product-id="{{ $car->id }}"
                                                                        value="Inactive"
                                                                        id="inactive_{{ $car->id }}"
                                                                        {{ $car->status == 'Inactive' ? 'checked' : '' }}>
                                                                    <label class="form-check-label ms-2"
                                                                        for="inactive_{{ $car->id }}">
                                                                        Inactive
                                                                    </label>

                                                                </div>

                                                            </div>
                                                            <div class="col">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="product_active_{{ $car->id }}"
                                                                        data-product-id="{{ $car->id }}"
                                                                        value="Active" id="active_{{ $car->id }}"
                                                                        {{ $car->status == 'Active' ? 'checked' : '' }}>
                                                                    <label class="form-check-label ms-2"
                                                                        for="active_{{ $car->id }}">
                                                                        Active
                                                                    </label>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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
                                        <option value="Active" {{ $user->status == 'Active' ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="Inactive" {{ $user->status == 'Inactive' ? 'selected' : '' }}>
                                            Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Plan
                                </h5>
                                @if ($activePlan)
                                    <table class="table table-responsive">
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div>Name: <b>{{ $activePlan->name }}
                                                            ({{ $activePlan->tag_line }})</b> </div>
                                                    <div>Amount: <b>{{ $activePlan->amount }}</b>
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; || Days:
                                                        <b>{{ $activePlan->days }}</b>
                                                    </div>
                                                    <div>Started at:
                                                        <b>{{ $activePlan->started_at->format('j M, Y @ h:i A') }}</b>
                                                    </div>
                                                    <div>Expired at:
                                                        <b>{{ $activePlan->expired_at->format('j M, Y @ h:i A') }}</b>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                @else
                                    @if ($plans->count())
                                        @foreach ($plans as $plan)
                                            <table class="table table-responsive">
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div>Name: <b>{{ $plan->name }}
                                                                    ({{ $plan->tag_line }})
                                                                </b> </div>
                                                            <div>Amount: <b>{{ $plan->amount }}</b>
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; || Days:
                                                                <b>{{ $plan->days }}</b>
                                                            </div>
                                                            <div><button type="button" id="active-plan"
                                                                    class="btn btn-sm btn-danger float-end"
                                                                    data-days="{{ $plan->days }}">Activate
                                                                    Plan</button></div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        @endforeach
                                    @endif
                                @endif
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Partner Verify
                                </h5>
                                <div>
                                    <select name="locked" class="form-control">
                                        <option value="Yes" {{ $user->locked == 'Yes' ? 'selected' : '' }}>Yes
                                        </option>
                                        <option value="No" {{ $user->locked == 'No' ? 'selected' : '' }}>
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
                                        <option value="Yes" {{ $user->verify == 'Yes' ? 'selected' : '' }}>Yes
                                        </option>
                                        <option value="No" {{ $user->verify == 'No' ? 'selected' : '' }}>
                                            No</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Block
                                </h5>
                                <div>
                                    <select name="block" class="form-control">
                                        <option value="Yes" {{ $user->block == 'Yes' ? 'selected' : '' }}>Yes
                                        </option>
                                        <option value="No" {{ $user->block == 'No' ? 'selected' : '' }}>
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
                                    @if ($user->getImage('image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $user->id }}" data-media="image"><i
                                                    class="bi bi-trash"></i></button>
                                            <a href="{{ $user->getImage('image') }}" target="_blank">
                                                <img class="img-account-profile img-fluid mb-2"
                                                    src="{{ $user->getImage('image', 'x200') }}" alt=""></a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Aadhar Image Front</div>
                                    <input type="file" name="aadhar_card_image" class="form-control"
                                        accept="image/*">
                                    @if ($user->getImage('aadhar_card_image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $user->id }}" data-media="aadhar_card_image"><i
                                                    class="bi bi-trash"></i></button>
                                            <a href="{{ $user->getImage('aadhar_card_image') }}" target="_blank">
                                                <img class="img-account-profile img-fluid mb-2"
                                                    src="{{ $user->getImage('aadhar_card_image', 'x200') }}"
                                                    alt=""></a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Aadhar Image Back</div>
                                    <input type="file" name="aadhar_card_image2" class="form-control"
                                        accept="image/*">
                                    @if ($user->getImage('aadhar_card_image2', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $user->id }}" data-media="aadhar_card_image2"><i
                                                    class="bi bi-trash"></i></button>
                                            <a href="{{ $user->getImage('aadhar_card_image2') }}" target="_blank">
                                                <img class="img-account-profile img-fluid mb-2"
                                                    src="{{ $user->getImage('aadhar_card_image2', 'x200') }}"
                                                    alt=""></a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Driving License Photo</div>
                                    <input type="file" name="driving_license_image" class="form-control"
                                        accept="image/*">
                                    @if ($user->getImage('driving_license_image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $user->id }}" data-media="driving_license_image"><i
                                                    class="bi bi-trash"></i></button>
                                            <a href="{{ $user->getImage('driving_license_image') }}" target="_blank">
                                                <img class="img-account-profile img-fluid mb-2"
                                                    src="{{ $user->getImage('driving_license_image', 'x200') }}"
                                                    alt=""></a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-12">
                    @if ($user->payments->count())
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Payment History
                                </h5>
                                <table class="table table-responsive">
                                    <tbody>
                                        @foreach ($user->payments as $payment)
                                            <tr>
                                                <td>
                                                    <div>Payment Id:</div>
                                                    <div>Payment Order Id:</div>
                                                    <div>Amount:</div>
                                                    <div>Status:</div>
                                                    <div>Payment Mode:</div>
                                                    <div>Reason:</div>
                                                </td>
                                                <td>
                                                    <div><b>{{ $payment->payment_id }}</b> </div>
                                                    <div><b>{{ $payment->payment_order_id }}</b> </div>
                                                    <div><b>{{ getPrice($payment->amount) }}</b> </div>
                                                    <div><b>{{ $payment->status }}</b> </div>
                                                    <div><b>{{ $payment->payment_mode }}</b> </div>
                                                    <div><b>{!! $payment->description !!}</b> </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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
    @stack('select2')
    <script>
        $('#show-pass').on('click', function() {
            let showPass = $(this).find('i');
            showPass.removeClass("bi-eye-slash").removeClass('bi-eye');
            let passInput = $('[name="password"]');
            if (passInput.attr('type') === 'password') {
                passInput.attr('type', 'text');
                showPass.addClass('bi-eye');
            } else {
                passInput.attr('type', 'password');
                showPass.addClass("bi-eye-slash");
            }
        });
        $('input[type="radio"][name^="product_active_"]').on('change', function() {
            const productId = $(this).data('product-id');
            const status = $(this).val(); // Either "Active" or "Inactive"

            $.ajax({
                url: `/products/${productId}/status`, // adjust to your route
                method: 'POST',
                data: {
                    status: status,
                },
                success: function(response) {
                    alert(`Car status updated to ${response.status}`);
                },
                error: function(xhr) {
                    alert('Failed to update status');
                }
            });
        });
        $("#active-plan").on("click", function(e) {
            e.preventDefault();
            let formdata = new FormData();

            formdata.append("id", {{ $user->id }});
            formdata.append("days", $(this).data('days'));
            $.ajax({
                url: "{{ route('users.active-plan') }}",
                type: 'POST',
                data: formdata,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(ajaxMessage).html(
                        '<div class="alert alert-info"><i class="fa fa-refresh fa-spin"></i> Please wait... </div>'
                    );
                },
                success: function(res) {
                    $(ajaxMessage).html('<div class="alert alert-success">' + res.message +
                        '</div>');
                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);
                },
                complete: function() {
                    $(this).find('[type=submit]').removeAttr('disabled');
                    setTimeout(function() {
                        $(ajaxMessage).html('');
                    }, 20000);
                },
                error: function(data) {
                    let response = JSON.parse(data.responseText);
                    if (data.status === 422) {
                        let errorString = '<ul class="ps-3 m-0">';
                        $.each(response.errors, function(key, value) {
                            errorString += '<li>' + value + '</li>';
                        });
                        errorString += '</ul>';
                        response = errorString;
                    } else {
                        response = response.message;
                    }

                    $(ajaxMessage).html('<div class="alert alert-danger">' + response +
                        '</div>');
                }
            });
        });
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

                formdata.append("id", {{ $user->id }});

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
