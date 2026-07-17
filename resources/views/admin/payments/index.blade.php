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
                                        <th>User</th>
                                        <th>Booking</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Payment ID</th>
                                        <th>Payment Order ID</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                    </tr>
                                </thead>
                                <tbody id="ajax-data">
                                    @include('admin.' . $rnm . '.pagination')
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
