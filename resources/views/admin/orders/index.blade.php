@extends('admin.layouts.app', [
    'title' => $tnm,
    'header' => true,
    'aside' => true,
])
@section('content')
    <main id="main" class="main">
        <section class="section dashboard">
            <div class="row">
                @include('admin.components.title-bar', [
                    'name' => $tnm,
                    'routeName' => $rnm,
                    'export' => true,
                    'import' => true,
                    'sorting' => true,
                    'create' => true,
                    'searchBar' => true,
                    'action' => true,
                    'script' => true,
                ])
                <div class="col-12">
                    <div class="card top-selling overflow-auto">
                        <div class="card-body pb-0">
                            @stack('title-bar')
                            <table class="table table-responsive">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="10%"><input type="checkbox"
                                                class="checkbox all-items-select">
                                        </th>
                                        <th>Booking ID</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Trip Start</th>
                                        <th>Booking Amount</th>
                                        <th>Payment Mode</th>
                                        <th>Booked at</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="ajax-data">
                                    @include('admin.orders.pagination')
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    @stack('import-modal')
@endsection

@push('script')
    @stack('listing-script')
@endpush
