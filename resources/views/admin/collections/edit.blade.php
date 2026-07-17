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
                                    <label class="form-label">Parent Collection</label>
                                    <select name="parent_id" class="form-control select2 rounded-0"
                                        data-placeholder="Choose one Collection">
                                        @foreach ($collections as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $collection->parent_id == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}</option>
                                            @foreach ($item->subCollections as $subItem)
                                                @if ($subItem->id != $collection->id)
                                                    <option value="{{ $subItem->id }}"
                                                        {{ $subItem->id == $collection->parent_id ? 'selected' : '' }}>-
                                                        {{ $subItem->name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name"
                                        value="{{ $collection->name }}">
                                </div>
                                <div class="col-12">
                                    @php
                                        $appUrl = config('app.url') . '/collections/' . $collection->slug;
                                    @endphp
                                    <label class="form-label">URL <b><a href="{{ $appUrl }}"
                                                target="new">({{ $appUrl }})</a></b></label>
                                    <input type="text" class="form-control" name="slug"
                                        value="{{ $collection->slug }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Tag Line</label>
                                    <input type="text" class="form-control" name="tag_line"
                                        value="{{ $collection->tag_line }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3">{{ $collection->description }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Menu Name</label>
                                    <input type="text" class="form-control" name="menu_name"
                                        value="{{ $collection->menu_name }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($products->count())
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Products
                                </h5>
                                <div class="col-12">
                                    <select name="product_ids[]" multiple class="form-control select2 rounded-0"
                                        data-placeholder="Choose products">
                                        @foreach ($products as $item)
                                            <option value="{{ $item->id }}"
                                                {{ in_array($item->id, $productIds) ? 'selected' : '' }}>
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Meta Tags (SEO)</div>
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label">Meta Title</label>
                                    <input type="text" name="meta_title" class="form-control"
                                        value="{{ $collection->meta_title }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Keywords</label>
                                    <textarea class="form-control" name="meta_keywords" rows="2">{{ $collection->meta_keywords }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Description</label>
                                    <textarea class="form-control" name="meta_description" rows="3">{{ $collection->meta_description }}</textarea>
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
                                        <option value="Active" {{ $collection->status == 'Active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="Inactive" {{ $collection->status == 'Inactive' ? 'selected' : '' }}>
                                            Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @if (Route::has($rnm . '.media'))
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Icon Image</div>
                                    <input type="file" name="icon_image" class="form-control" accept="image/*">
                                    @if ($collection->getImage('icon_image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $collection->id }}" data-media="icon_image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $collection->getImage('icon_image', 'x200') }}" alt="">
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Image</div>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    @if ($collection->getImage('image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $collection->id }}" data-media="image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $collection->getImage('image', 'x200') }}" alt="">
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Banner Image</div>
                                    <input type="file" name="banner_image" class="form-control" accept="image/*">
                                    @if ($collection->getImage('banner_image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $collection->id }}" data-media="banner_image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $collection->getImage('banner_image', 'x200') }}" alt="">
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
        @if (!$collection->parent_id)
            $('[name="parent_id"]').val('').trigger('change');
        @endif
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

                formdata.append("id", {{ $collection->id }});
                @stack('get-text-area')

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
