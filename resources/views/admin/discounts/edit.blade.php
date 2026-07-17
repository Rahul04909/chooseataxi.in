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
                                    <input type="text" class="form-control" name="name" value="{{ $discount->name }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Code</label>
                                    <input type="text" class="form-control" name="code" value="{{ $discount->code }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Type</label>
                                    <select name="type" class="form-control">
                                        <option value="Percentage">Percentage</option>
                                        <option value="Fixed amount">Fixed amount</option>
                                        <option value="Free shipping">Free shipping</option>
                                        <option value="Buy X get Y">Buy X get Y</option>
                                    </select>
                                </div>
                                <div class="col-6 discount-value">
                                    <label class="form-label">Value</label>
                                    <input type="text" class="form-control" name="value"
                                        value="{{ $discount->value }}">
                                </div>
                                <div class="col-6 free-products" style="display:none">
                                    <label class="form-label">Product</label>
                                    <select name="product_id" class="form-control select2 rounded-0"
                                        data-placeholder="Choose one Collection">
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}">
                                                {{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Applied to</div>
                            <div class="row">
                                <div class="col-12">
                                    <select name="applied_to" class="form-control">
                                        <option value="All">All</option>
                                        <option value="Collections">Collections</option>
                                        <option value="Products">Products</option>
                                    </select>
                                </div>
                                <div class="col-12 collections" style="display:none">
                                    <label class="form-label">Collection</label>
                                    <select name="collection_ids[]" multiple class="form-control select2 rounded-0"
                                        data-placeholder="Choose Collections">
                                        @foreach ($collections as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->name }}</option>
                                            @foreach ($item->subCollections as $subItem)
                                                <option value="{{ $subItem->id }}">-
                                                    {{ $subItem->name }}
                                                </option>
                                            @endforeach
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 products" style="display:none">
                                    <label class="form-label">Product</label>
                                    <select name="product_ids[]" multiple class="form-control select2 rounded-0"
                                        data-placeholder="Choose Products">
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}">
                                                {{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Requirements</div>
                            <div class="row">
                                <div class="col-12">
                                    <select name="requirements" class="form-control">
                                        <option value="None">None</option>
                                        <option value="Minimum Amount">Minimum Amount</option>
                                        <option value="Minimum Quantity">Minimum Quantity</option>
                                    </select>
                                </div>
                                <div class="col-12 requirements" style="display: none">
                                    <label class="form-label">Value</label>
                                    <input type="number" name="requirements_value" class="form-control"
                                        value="{{ $discount->requirements_value }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Eligibility</div>
                            <div class="row">
                                <div class="col-12">
                                    <select name="eligibility" class="form-control">
                                        <option value="Everyone">Everyone</option>
                                        <option value="Groups">Groups</option>
                                        <option value="Customers">Customers</option>
                                    </select>
                                </div>
                                <div class="col-12 roles" style="display: none;">
                                    <label class="form-label">Groups</label>
                                    <select name="role_ids[]" multiple class="form-control select2 rounded-0"
                                        data-placeholder="Select groups">
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}">
                                                {{ $role->display_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 users" style="display: none;">
                                    <label class="form-label">Customers</label>
                                    <select name="user_ids[]" multiple class="form-control select2 rounded-0"
                                        data-placeholder="Select customers">
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">
                                                {{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Set Limit</div>
                            <div class="row">
                                <div class="col-4">
                                    <label class="form-label">Usage limit</label>
                                    <input type="number" name="usage_limit" class="form-control"
                                        value="{{ $discount->usage_limit }}">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">User limit</label>
                                    <input type="number" name="user_limit" class="form-control"
                                        value="{{ $discount->user_limit }}">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Discount upto (in Rs)</label>
                                    <input type="number" name="up_to_value" class="form-control"
                                        value="{{ $discount->up_to_value }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Date Validation</div>
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label">Start date</label>
                                    <input type="date" name="start_date" class="form-control"
                                        value="{{ $discount->start_date }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Start time</label>
                                    <input type="time" name="start_time" class="form-control"
                                        value="{{ $discount->start_time }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">End date</label>
                                    <input type="date" name="end_date" class="form-control"
                                        value="{{ $discount->end_date }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">End time</label>
                                    <input type="time" name="end_time" class="form-control"
                                        value="{{ $discount->end_time }}">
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
                                        <option value="Active" {{ $discount->status == 'Active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="Inactive" {{ $discount->status == 'Inactive' ? 'selected' : '' }}>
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
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </main>
    @stack('image-alt-view')
@endsection

@push('script')
    @stack('media-script')
    @stack('text-area')
    @stack('select2')
    <script>
        $('[name="requirements"]').on("change", function() {
            switch ($(this).val()) {
                case 'None':
                    $(".requirements").hide();
                    break;
                default:
                    $(".requirements").show();
                    break;
            }
        });
        $('[name="type"]').on("change", function() {
            $(".free-products, .discount-value").hide();
            switch ($(this).val()) {
                case 'Percentage':
                    $(".discount-value").show();
                    break;
                case 'Fixed amount':
                    $(".discount-value").show();
                    break;
                case 'Free shipping':
                    break;
                case 'Buy X get Y':
                    $(".free-products").show();
                    break;
                default:
                    $(".discount-value").show();
                    break;
            }
        });
        $('[name="applied_to"]').on("change", function() {
            $(".collections, .products").hide();
            switch ($(this).val()) {
                case 'Collections':
                    $(".collections").show();
                    break;
                case 'Products':
                    $(".products").show();
                    break;
                default:

                    break;
            }
        });
        $('[name="eligibility"]').on("change", function() {
            $(".roles, .users").hide();
            switch ($(this).val()) {
                case 'Groups':
                    $(".roles").show();
                    break;
                case 'Customers':
                    $(".users").show();
                    break;
                default:

                    break;
            }
        });
        @stack('image-alt-method')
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

                formdata.append("id", {{ $discount->id }});
                @stack('get-text-area')

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
