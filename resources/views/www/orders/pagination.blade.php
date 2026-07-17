@if ($orders->count())
    @foreach ($orders as $order)
        <div class="col-12">
            @include('www.orders.card', ['view' => true])
        </div>
    @endforeach

    @if ($orders->hasPages())
        {{ $orders->links() }}
    @endif
@else
    <div class="container-xxl py-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <i class="bi bi-exclamation-triangle display-1 text-primary"></i>
                    <h1 class="display-1">Sorry!</h1>
                    <h1 class="mb-4">Booking not found</h1>
                    <p class="mb-4">We’re sorry, There is no one booking! Maybe go
                        to
                        our search page or try to use a search?</p>
                    <a class="btn btn-primary rounded-pill py-3 px-5" href="{{ route('www.home') }}">Continue
                        Booking</a>
                </div>
            </div>
        </div>
    </div>
@endif
