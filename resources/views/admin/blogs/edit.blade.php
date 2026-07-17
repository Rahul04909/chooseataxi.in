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
                                    <input type="text" class="form-control" name="name" value="{{ $blog->name }}">
                                </div>
                                <div class="col-12">
                                    @php
                                        $appUrl = config('app.url') . '/blogs/' . $blog->slug;
                                    @endphp
                                    <label class="form-label">URL <b><a href="{{ $appUrl }}"
                                                target="new">({{ $appUrl }})</a></b></label>
                                    <input type="text" class="form-control" name="slug" value="{{ $blog->slug }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Tag Line</label>
                                    <input type="text" class="form-control" name="tag_line"
                                        value="{{ $blog->tag_line }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea id="textarea" class="form-control" name="description" placeholder="Description" rows="3">{{ $blog->description }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Meta Tags (SEO)</div>
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label">Meta Title</label>
                                    <input type="text" name="meta_title" class="form-control"
                                        value="{{ $blog->meta_title }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Keywords</label>
                                    <textarea class="form-control" name="meta_keywords" rows="2">{{ $blog->meta_keywords }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Description</label>
                                    <textarea class="form-control" name="meta_description" rows="3">{{ $blog->meta_description }}</textarea>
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
                                        <option value="Active" {{ $blog->status == 'Active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="Inactive" {{ $blog->status == 'Inactive' ? 'selected' : '' }}>
                                            Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @if ($collections->count())
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        Collections
                                    </h5>
                                    <div class="col-12">
                                        <select name="collection_ids[]" multiple class="form-control select2 rounded-0"
                                            data-placeholder="Choose collections">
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
                        {{-- @dd($blog) --}}
                        @if (Route::has($rnm . '.media'))
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Image</div>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    @if ($blog->getImage('image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $blog->id }}" data-media="image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $blog->getImage('image', 'x200') }}"
                                                alt="{{ $blog->getImageAlt('image', 2) }}"
                                                data-img-id="{{ $blog->getImageAlt('image', 1) }}">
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
    @stack('image-alt-view')
@endsection

@push('script')
    @stack('media-script')
    @stack('text-area')
    @stack('select2')
    <script>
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

                formdata.append("id", {{ $blog->id }});
                @stack('get-text-area')

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
