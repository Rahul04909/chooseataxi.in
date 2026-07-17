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
                                    <label class="form-label">Project</label>
                                    <select name="project_id" class="form-control select2 rounded-0"
                                        data-placeholder="Choose one project">
                                        @foreach ($projects as $project)
                                            <option value="{{ $project->id }}">
                                                {{ $project->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Tax</label>
                                    <input type="number" class="form-control" name="gst">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Discount</label>
                                    <input type="number" class="form-control" name="discount">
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

                                <li>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend"> <i
                                                        class="bi bi-grip-vertical input-group-text"></i>
                                                </div>
                                                <input type="text" name="names[]" class="form-control" value="">
                                                <input type="text" name="amounts[]" class="form-control" value="">
                                                <div class="input-group-append">
                                                    <button class="btn btn-danger remove-point float-end rounded-0"
                                                        type="button" fdprocessedid="3m3lci"><i
                                                            class="bi bi-trash"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
                                        <option value="Unpaid" selected="">Unpaid </option>
                                        <option value="Paid">Paid </option>
                                        <option value="Cancelled"> Cancelled </option>
                                        <option value="Returned"> Returned </option>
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
                                        <option value="Cash">Cash</option>
                                        <option value="UPI">UPI</option>
                                        <option value="NEFT">NEFT</option>
                                        <option value="Cheque">Cheque</option>
                                        <option value="IMPS">IMPS</option>
                                        <option value="RTGS">RTGS</option>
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

                @stack('call-ajax')

                return false;
            }
        });
    </script>
@endpush
