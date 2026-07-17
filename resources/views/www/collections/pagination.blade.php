@foreach ($collections as $collection)
    <div class="col-lg-6 col-sm-6">
        @include('www.collections.card', ['lazy' => false])
    </div>
@endforeach
@if ($collections->hasPages())
    {{ $collections->links() }}
@endif
