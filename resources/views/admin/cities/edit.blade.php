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
                                    <label class="form-label">Country </label>
                                    <select name="country_id" class="form-control select2 select2-country rounded-0"
                                        data-placeholder="Choose one country">
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}"
                                                {{ @$city->state->country_id == $country->id ? 'selected' : '' }}>
                                                {{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">State </label>
                                    <select name="state_id" class="form-control select2 select2-state rounded-0"
                                        data-placeholder="Choose one state">
                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}"
                                                {{ $city->state_id == $state->id ? 'selected' : '' }}>
                                                {{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" value="{{ $city->name }}">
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
                                        <option value="Active" {{ $city->status == 'Active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="Inactive" {{ $city->status == 'Inactive' ? 'selected' : '' }}>
                                            Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @if ($collections->count())
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        Trip types
                                    </h5>
                                    <div class="col-12">
                                        <select name="collection_ids[]" multiple class="form-control select2 rounded-0"
                                            data-placeholder="Choose trip types">
                                            @foreach ($collections as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ in_array($item->id, $collectionIds) ? 'selected' : '' }}>
                                                    {{ $item->name }}</option>
                                                @foreach ($item->subCollections as $subItem)
                                                    <option value="{{ $subItem->id }}"
                                                        {{ in_array($subItem->id, $collectionIds) ? 'selected' : '' }}>
                                                        -
                                                        {{ $subItem->name }}
                                                    </option>
                                                @endforeach
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if (Route::has($rnm . '.media'))
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Image</div>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    @if ($city->getImage('image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $city->id }}" data-media="image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $city->getImage('image', 'x200') }}" alt="">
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
    @stack('text-area')
    @stack('select2')
    <script>
        @if (!$city->state->country_id)
            $(".select2-country").val('').trigger('change');
        @endif
        @if (!$city->state_id)
            $(".select2-state").val('').trigger('change');
        @endif
        $(".select2-country").on("change", function() {
            let formdata = new FormData();

            formdata.append("country_id", $(this).val());

            $.ajax({
                url: "{{ route('states-by-country-id') }}",
                type: 'POST',
                data: formdata,
                contentType: false,
                processData: false,
                success: function(res) {
                    $('[name="state_id"]').html('<option value="">-- Choose one state --</option>');
                    $.each(res.data.states, function(key, value) {
                        $('[name="state_id"]').append('<option value="' + value
                            .id + '">' + value.name + '</option>');
                    });
                },
                error: function(data) {
                    var response = JSON.parse(data.responseText);
                    if (data.status === 422) {
                        var errorString = '<ul class="ps-3 m-0">';
                        $.each(response.errors, function(key, value) {
                            errorString += '<li>' + value + '</li>';
                        });
                        errorString += '</ul>';
                        response = errorString;
                    } else {
                        response = response.error;
                    }

                    $(ajaxMessage).html('<div class="alert alert-danger">' + response +
                        '</div>');
                }
            });
            return false;
        });
        $("#ajax-form").validate({
            rules: {
                country_id: {
                    required: true,
                },
                state_id: {
                    required: true,
                },
                name: {
                    required: true,
                },
                status: {
                    required: true,
                },
            },
            messages: {
                country_id: "*Please select a country",
                state_id: "*Please select a state",
                name: "*Please enter name",
                status: "*Please select status",
            },
            submitHandler: function(form) {

                $(this).find('[type=submit]').attr('disabled', '');

                let formdata = new FormData(form);

                formdata.append("id", {{ $city->id }});
                @stack('get-text-area')

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
