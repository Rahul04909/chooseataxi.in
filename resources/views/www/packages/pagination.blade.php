@if ($packages->count())
    @foreach ($packages as $package)
        <div class="col-md-4 mb-4">
            @include('www.packages.card', ['package' => $package])
        </div>
    @endforeach

    @if ($packages->hasPages())
        <div class="col-12 mb-4 text-center">
            {{ $packages->links() }}
        </div>
    @endif
@else
    <div class="col-lg-12 col-md-12 d-flex align-items-stretch">
        <p>Sorry! Not found</p>
    </div>
@endif
