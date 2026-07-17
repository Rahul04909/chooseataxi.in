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
                                    <label for="form-label">Vendor</label>
                                    <select name="vendor_id" class="form-control select2 rounded-0"
                                        data-placeholder="Choose a vendor">
                                        @foreach ($vendors as $vendor)
                                            <option value="{{ $vendor->id }}">
                                                {{ $vendor->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Invoice no.</label>
                                    <input type="text" class="form-control" name="invoice_no">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Invoice date</label>
                                    <input type="date" class="form-control" name="invoice_date">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Invoice time</label>
                                    <input type="time" class="form-control" name="invoice_time">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Note</label>
                                    <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Biiling details</div>
                            <div class="row gy-2">
                                <div class="col-12">
                                    <label class="form-label">Subtotal</label>
                                    <input type="number" class="form-control " name="subtotal" step="0.01">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">GST value (in %)</label>
                                    <input type="number" class="form-control " name="gst_value">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">GST amount</label>
                                    <input type="number" class="form-control " name="gst_amount" step="0.01">
                                </div>
                                <div class="col-12 ">
                                    <label class="form-label">Total</label>
                                    <input type="number" class="form-control bg-success text-white "
                                        name="total" step="0.01">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Paid amount</label>
                                    <input type="number" class="form-control " name="paid_amount" step="0.01">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Due date</label>
                                    <input type="date" class="form-control" name="due_date">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Due time</label>
                                    <input type="time" class="form-control" name="due_time">
                                </div>
                                <div class="col-4 ">
                                    <label class="form-label">Due amount</label>
                                    <input type="number" class="form-control bg-danger text-white "
                                        name="due_amount" step="0.01">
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
                                    Type 
                                </h5>
                                <div>
                                    <select name="type" class="form-control">
                                        <option value="Purchased">Purchased</option>
                                        <option value="Returned">Returned</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"> Payment mode </h5>
                                <div>
                                    <select name="payment_mode" class="form-control">
                                        <option value="Cash">Cash</option>
                                        <option value="NEFT">NEFT</option>
                                        <option value="UPI">UPI</option>
                                        <option value="Cheque">Cheque</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @if (Route::has($rnm . '.media'))
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Image</div>
                                    <input type="file" name="image" class="form-control"
                                        accept="image/*">
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Products
                                <button class="btn btn-info btn-sm add-purchase-product float-end" type="button"><i
                                        class="bi bi-plus"></i> Add</button>
                            </h5>
                            <div class="row">
                                <div class="col-6">
                                    Products
                                </div>
                                <div class="col">
                                    Cost
                                </div>
                                <div class="col">
                                    MRP
                                </div>
                                <div class="col">
                                    Quantity
                                </div>
                            </div>
                            <ul class="list-sortable" id="purchase-products">
                                <li>
                                    <div class="row g-0">
                                        <div class="col-6">
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <i class="bi bi-grip-vertical input-group-text"></i>
                                                </div>
                                                <select name="product_id[]" class="form-control select2 rounded-0"
                                                    data-placeholder="Choose a product">
                                                    @foreach ($products as $product)
                                                        <option value="{{ $product->id }}">
                                                            {{ $product->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <input type="number" name="cost[]" class="form-control"
                                                value="" step="0.01" placeholder="Cost">
                                        </div>
                                        <div class="col">
                                            <input type="number" name="mrp[]" class="form-control"
                                                value="" step="0.01" placeholder="MRP">
                                        </div>
                                        <div class="col">
                                            <div class="input-group mb-3">
                                                <input type="number" name="quantity[]" class="form-control"
                                                    placeholder="Quantity" value="">
                                                <div class="input-group-append">
                                                    <button
                                                        class="btn btn-danger remove-purchase-product float-end rounded-0"
                                                        type="button">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>
@endsection

@push('script')
    <style>
        .ui-state-highlight-purchase-products {
            height: 45px !important;
            background-color: #bdc6d3;
            border: 1px dashed #d7d7d7;
        }
    </style>
    @stack('text-area')
    @stack('select2')
    <script>
        $("#purchase-products").sortable({
            placeholder: "ui-state-highlight-purchase-products"
        }).disableSelection();


        $(wrapper).on("click", ".add-purchase-product", function() {
            $('#purchase-products').append(
                '<li> <div class="row g-0"> <div class="col-6"> <div class="input-group mb-3"> <div class="input-group-prepend"> <i class="bi bi-grip-vertical input-group-text"></i> </div> <select name="product_id[]" class="form-control select2 rounded-0" data-placeholder="Choose a product"> @foreach ($products as $product) <option value="{{ $product->id }}"> {{ $product->name }}</option> @endforeach </select> </div> </div> <div class="col"> <input type="number" name="cost[]" class="form-control" value="" step="0.01" placeholder="Cost"> </div> <div class="col"> <input type="number" name="mrp[]" class="form-control" value="" step="0.01" placeholder="MRP"> </div> <div class="col"> <div class="input-group mb-3"> <input type="number" name="quantity[]" class="form-control" placeholder="Quantity" value=""> <div class="input-group-append"> <button class="btn btn-danger remove-purchase-product float-end rounded-0" type="button"> <i class="bi bi-trash"></i> </button> </div> </div> </div> </div> </li>'
            );
            $('.select2').select2({
                theme: 'bootstrap-5',
                allowClear: true,
            });
        });
        $(wrapper).on("click", ".remove-purchase-product", function() {
            $(this).parent().parent().parent().parent().parent().remove();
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

                formdata.append("note", $('#textarea').summernote('code'));

                @stack('call-ajax')

                return false;
            }
        });
    </script>
@endpush
