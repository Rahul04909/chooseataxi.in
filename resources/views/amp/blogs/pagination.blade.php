@if ($blogs->count())
    @foreach ($blogs as $blog)
        <div class="col-md-4 mb-4">
            @include('amp.blogs.card', ['blog' => $blog])
        </div>
    @endforeach

    @if ($blogs->hasPages())
        <div class="col-12 mb-4 text-center">
            {{ $blogs->links() }}
        </div>
    @endif
@else
    <div class="col-lg-12 col-md-12 d-flex align-items-stretch">
        <p>Sorry! Not found</p>
    </div>
@endif
