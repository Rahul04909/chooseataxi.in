<div class="row g-2">
    @php
        $package->drop_city = $package->drop_city ? $package->drop_city : $package->pickup_city;
    @endphp
    @empty(!$package->pickup_city)
        @if ($package->sourceIds->count())
            <div class="col-12 col-sm-4">
                <div class="border border-1 rounded-2 p-3">
                    <div class="border-start border-5 border-primary ps-4">
                        <div class="text-body  mb-2 h6">Cab From {{ $package->pickup_city }}
                        </div>
                    </div>
                    <ul class="routes">
                        @foreach ($package->sourceIds as $route)
                            <li>
                                <a href="{{ route('www.packages.show', $route->slug) }}">{{ $route->name }}</a>
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>
        @endif
    @endempty
    @empty(!$package->pickup_city)
        @if ($package->sourceTopCitiesIds->count())
            <div class="col-12 col-sm-4">
                <div class="border border-1 rounded-2 p-3">
                    <div class="border-start border-5 border-primary ps-4">
                        <div class="text-body  mb-2 h6">Cab to
                            {{ $package->pickup_city }}
                        </div>
                    </div>
                    <ul class="routes">
                        @foreach ($package->sourceTopCitiesIds as $route)
                            <li>
                                <a href="{{ route('www.packages.show', $route->slug) }}">{{ $route->name }}</a>
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>
        @endif
    @endempty
    @empty(!$package->drop_city)
        @if ($package->destinationTopCitiesIds->count())
            <div class="col-12 col-sm-4">
                <div class="border border-1 rounded-2 p-3">
                    <div class="border-start border-5 border-primary ps-4">
                        <div class="text-body  mb-2 h6">Cab from
                            {{ $package->drop_city }}
                        </div>
                    </div>
                    <ul class="routes">
                        @foreach ($package->destinationTopCitiesIds as $route)
                            <li>
                                <a href="{{ route('www.packages.show', $route->slug) }}">{{ $route->name }}</a>
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>
        @endif
    @endempty
    @empty(!$package->drop_city)
        @if ($package->destinationIds->count())
            <div class="col-12 col-sm-4">
                <div class="border border-1 rounded-2 p-3">
                    <div class="border-start border-5 border-primary ps-4">
                        <div class="text-body  mb-2 h6">Cab to {{ $package->drop_city }}
                        </div>
                    </div>
                    <ul class="routes">
                        @foreach ($package->destinationIds as $route)
                            <li>
                                <a href="{{ route('www.packages.show', $route->slug) }}">{{ $route->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    @endempty
    @empty(!$package->pickup_city)
        @if ($package->sourceNearbyCitiesIds->count())
            <div class="col-12 col-sm-4">
                <div class="border border-1 rounded-2 p-3">
                    <div class="border-start border-5 border-primary ps-4">
                        <div class="text-body  mb-2 h6">Nearby cities in
                            {{ $package->pickup_city }}
                        </div>
                    </div>
                    <ul class="routes">
                        @foreach ($package->sourceNearbyCitiesIds as $route)
                            <li>
                                <a href="{{ route('www.packages.show', $route->slug) }}">{{ $route->name }}</a>
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>
        @endif
    @endempty
    @empty(!$package->drop_city)
        @if ($package->destinationNearbyCitiesIds->count())
            <div class="col-12 col-sm-4">
                <div class="border border-1 rounded-2 p-3">
                    <div class="border-start border-5 border-primary ps-4">
                        <div class="text-body  mb-2 h6">Nearby cities
                            in {{ $package->drop_city }}
                        </div>
                    </div>
                    <ul class="routes">
                        @foreach ($package->destinationNearbyCitiesIds as $route)
                            <li>
                                <a href="{{ route('www.packages.show', $route->slug) }}">{{ $route->name }}</a>
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>
        @endif
    @endempty
    @empty(!$package->pickup_city)
        @if ($package->sourceAirportIds->count())
            <div class="col-12 col-sm-4">
                <div class="border border-1 rounded-2 p-3">
                    <div class="border-start border-5 border-primary ps-4">
                        <div class="text-body  mb-2 h6">Airport Taxi services
                        </div>
                    </div>
                    <ul class="routes">
                        @foreach ($package->sourceAirportIds as $route)
                            <li>
                                <a href="{{ route('www.packages.show', $route->slug) }}">{{ $route->name }}</a>
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>
        @endif
    @endempty



    {{-- @if ($package->destinationAirportIds->count())
            <div class="col-12 col-sm-4">
                <div class="border border-1 rounded-2 p-3">
                    <div class="border-start border-5 border-primary ps-4">
                        <div class="text-body  mb-2 h6">Airport taxi from {{ $package->drop_city }}
                        </div>
                    </div>
                    <ul class="routes">
                        @foreach ($package->destinationAirportIds as $route)
                            <li>
                                <a href="{{ route('www.packages.show', $route->slug) }}">{{ $route->name }}</a>
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>
        @endif --}}

    {{-- @if ($package->topIds->count())
        <div class="col-12 col-sm-4">
            <div class="border border-1 rounded-2 p-3">
                <div class="border-start border-5 border-primary ps-4">
                    <div class="text-body  mb-2 h6">Top 50 Cities
                    </div>
                </div>
                <ul class="routes">
                    @foreach ($package->topIds as $route)
                        <li>
                            <a href="{{ route('www.packages.show', $route->slug) }}">{{ $route->name }}</a>
                        </li>
                    @endforeach

                </ul>
            </div>
        </div>
    @endif --}}

</div>
