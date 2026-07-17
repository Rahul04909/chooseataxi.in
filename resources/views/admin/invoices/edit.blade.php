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
                                    <input type="text" class="form-control" name="name" value="{{ $invoice->name }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Project</label>
                                    <select name="project_id" class="form-control select2 rounded-0"
                                        data-placeholder="Choose one project">
                                        @foreach ($projects as $project)
                                            <option value="{{ $project->id }}"
                                                {{ $invoice->project_id == $project->id ? 'selected' : '' }}>
                                                {{ $project->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Tax</label>
                                    <input type="number" class="form-control" name="gst" value="{{ $invoice->gst }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Discount</label>
                                    <input type="number" class="form-control" name="discount"
                                        value="{{ $invoice->discount }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Services
                                <button class="btn btn-info btn-sm add-point float-end" type="button"><i
                                        class="bi bi-plus"></i> Add</button>
                            </h5>
                            <ul class="list-sortable" id="points">
                                @if ($invoice->points)
                                    @foreach ($invoice->points as $point)
                                        <li>
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend"> <i
                                                                class="bi bi-grip-vertical input-group-text"></i>
                                                        </div>
                                                        <input type="text" name="names[]" class="form-control"
                                                            value="{{ $point->name }}">
                                                        <input type="text" name="amounts[]" class="form-control"
                                                            value="{{ $point->amount }}">
                                                        <div class="input-group-append">
                                                            <button class="btn btn-danger remove-point float-end rounded-0"
                                                                type="button" fdprocessedid="3m3lci"><i
                                                                    class="bi bi-trash"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                @else
                                    <li>
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="input-group mb-3">
                                                    <div class="input-group-prepend"> <i
                                                            class="bi bi-grip-vertical input-group-text"></i>
                                                    </div>
                                                    <input type="text" name="names[]" class="form-control"
                                                        value="">
                                                    <input type="text" name="amounts[]" class="form-control"
                                                        value="">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-danger remove-point float-end rounded-0"
                                                            type="button" fdprocessedid="3m3lci"><i
                                                                class="bi bi-trash"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    <div class="card">

                        <div class="card-body">
                            <h5 class="text-uppercase mb-4">BILLING SUMMARY
                                <button class="btn btn btn-sm btn-info float-end invoice-download">
                                    <i class="bi bi-cloud"></i>
                                    <span>Download</span>
                                </button>
                            </h5>
                            <ul class="list-unstyled mb-0">
                                <li class="d-flex align-items-center justify-content-between"><strong
                                        class="text-uppercase small font-weight-bold">Subtotal</strong><span
                                        class="">{{ getPrice($invoice->subtotal) }}</span>

                                </li>
                                <li class="my-3"></li>
                                @if ($invoice->gst)
                                    <li class="d-flex align-items-center justify-content-between mb-4">
                                        <strong class="text-uppercase small font-weight-bold">GST
                                            ({{ $invoice->gst }}%)</strong><span>{{ getPrice($invoice->gst_amount) }}</span>
                                    </li>
                                @endif
                                @if ($invoice->discount)
                                    <li class="d-flex align-items-center justify-content-between mb-4">
                                        <strong class="text-uppercase small font-weight-bold">Service
                                            discount</strong><span>-{{ getPrice($invoice->discount) }}</span>
                                    </li>
                                @endif
                                <li>
                                    <hr>
                                </li>


                                <li class="d-flex align-items-center justify-content-between mb-4"><strong
                                        class="text-uppercase small font-weight-bold">Total</strong><span
                                        class="text-primary">{{ getPrice($invoice->total) }}</span>
                                </li>
                            </ul>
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
                                        <option value="Unpaid" {{ $invoice->status == 'Unpaid' ? 'selected' : '' }}>
                                            Unpaid </option>
                                        <option value="Paid" {{ $invoice->status == 'Paid' ? 'selected' : '' }}>Paid
                                        </option>
                                        <option value="Cancelled" {{ $invoice->status == 'Cancelled' ? 'selected' : '' }}>
                                            Cancelled </option>
                                        <option value="Returned" {{ $invoice->status == 'Returned' ? 'selected' : '' }}>
                                            Returned </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Payment mode
                                </h5>
                                <div>
                                    <select name="payment_mode" class="form-control">
                                        <option value="Cash" {{ $invoice->payment_mode == 'Cash' ? 'selected' : '' }}>
                                            Cash
                                        </option>
                                        <option value="UPI" {{ $invoice->payment_mode == 'UPI' ? 'selected' : '' }}>UPI
                                        </option>
                                        <option value="NEFT" {{ $invoice->payment_mode == 'NEFT' ? 'selected' : '' }}>
                                            NEFT
                                        </option>
                                        <option value="Cheque" {{ $invoice->payment_mode == 'Cheque' ? 'selected' : '' }}>
                                            Cheque</option>
                                        <option value="IMPS" {{ $invoice->payment_mode == 'IMPS' ? 'selected' : '' }}>
                                            IMPS
                                        </option>
                                        <option value="RTGS" {{ $invoice->payment_mode == 'RTGS' ? 'selected' : '' }}>
                                            RTGS</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @if (Route::has($rnm . '.media'))
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Image</div>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    @if ($invoice->getImage('image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $invoice->id }}" data-media="image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $invoice->getImage('image', 'x200') }}" alt="">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </form>
        <form name="download" method="POST" action="{{ route('invoices.download', $invoice->id) }}">
            @csrf
        </form>
    </main>
@endsection

@push('script')
    @stack('media-script')
    @stack('select2')
    <style>
        .ui-state-highlight-points {
            height: 45px !important;
            background-color: #bdc6d3;
            border: 1px dashed #d7d7d7;
        }
    </style>
    <script>
        $(".invoice-download").on("click", function() {
            document.download.submit();
        });

        $("#points").sortable({
            placeholder: "ui-state-highlight-points"
        }).disableSelection();


        $(wrapper).on("click", ".add-point", function() {
            $('#points').append(
                '<li> <div class="row"> <div class="col-12"> <div class="input-group mb-3"> <div class="input-group-prepend"> <i class="bi bi-grip-vertical input-group-text"></i> </div> <input type="text" name="names[]" class="form-control" value=""> <input type="text" name="amounts[]" class="form-control" value=""> <div class="input-group-append"> <button class="btn btn-danger remove-point float-end rounded-0" type="button"><i class="bi bi-trash"></i></button> </div> </div> </div> </div> </li>'
            );
            $('#points').fadeIn();
        });

        $(wrapper).on("click", ".remove-point", function() {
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

                formdata.append("id", {{ $invoice->id }});

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
