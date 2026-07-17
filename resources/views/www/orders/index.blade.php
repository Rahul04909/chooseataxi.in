@extends('www.layouts.app', [
    'title' => @$page->meta_title,
    'keywords' => @$page->keywords_description,
    'description' => @$page->meta_description,
    'image' => @$page->image,
    'header' => true,
    'footer' => true,
])
@section('content')
    @include('www.layouts.hero', ['title' => @$page->meta_title])
    <div class="container">
        <section class="py-5">
            <div class="container p-0">
                <div class="row">
                    <div class="col-lg-3 order-2 order-lg-1">
                        @include('www.account.sidebar')
                    </div>
                    <div class="col-lg-9 order-1 order-lg-2 mb-5 mb-lg-0">
                        <div class="row gy-5 justify-content-center" id="ajax-data">
                            @include('www.orders.pagination')
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('script')
    <script>
        $(document).on('click', '.pagination a', function(event) {
            event.preventDefault();
            page = $(this).attr('href').split('page=')[1];
            fetch_data();
        });
        $('[name="search"]').on('keyup', function() {
            page = '';
            fetch_data();
        });

        function getParams() {
            var inputs = {};

            search = $("[name=search]").val();

            if (typeof(page) !== "undefined")
                inputs.page = page;

            if (typeof(search) !== "undefined") {
                if (search != "")
                    inputs.search = search;
            }

            var params = [];

            for (var key in inputs) {
                if (inputs.hasOwnProperty(key)) {
                    params.push(key + "=" + encodeURIComponent(inputs[key]));
                }
            }

            if (params.length)
                return '?' + params.join("&");
            else
                return '';
        }

        function fetch_data() {
            let url = "{{ route('www.orders.index') }}" + getParams();
            var obj = {
                Title: "{{ @$page->meta_title }}",
                Url: url
            };

            history.pushState(obj, obj.Title, obj.Url);

            $.ajax({
                url: url,
                type: 'get',
                success: function(res) {
                    $('#ajax-data').html(res);
                }
            });
        }
    </script>
@endpush
