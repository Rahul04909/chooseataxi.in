@if ($orders->count())
    @foreach ($orders as $order)
        @php
            switch ($order->type) {
                case 'One Way Trip':
                    $typeClass = 'info';
                    break;
                case 'Round Trip':
                    $typeClass = 'dark';
                    break;
                case 'Local / Rental Trip':
                    $typeClass = 'danger';
                    break;
                default:
                    $typeClass = 'info';
                    break;
            }
        @endphp
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $order->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $order->id) }}">
                <span class="text-primary fw-bold">{{ $order->order_no }}</span>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $order->id) }}">
                <span class="text-primary fw-bold">{{ $order->name }}
                    <br>{{ $order->phone_code . '-' . $order->phone }}</span>
            </td>
            <td>
                <span class="badge bg-{{ $typeClass }}">{{ $order->type }}</span> <br>
            </td>
            <td>
                {{ $order->start_time->format('h:i A') . ' @ ' . $order->start_date->format('j M, Y') }}
            </td>
            <td>
                {{ getAmount($order->total) }}
            </td>
            <td>
                <span
                    class="badge bg-{{ $order->payment_mode == 'Online' ? 'success' : 'danger' }}">{{ $order->payment_mode }}</span>
                @empty(!$order->payment_confirmed)
                    ({{ $order->payment_confirmed }})
                @endempty

            </td>
            <td>
                {{ $order->created_at->format('h:i A @ j M, Y') }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $order->status == 'Booking Confirmed' ? 'success' : 'danger' }}">{{ $order->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="6">
            @if ($orders->hasPages())
                {{ $orders->links() }}
            @endif
        </td>
        <td>
            @if ($orders->hasPages())
                <select name="records_limit" class="form-control">
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            @endif
        </td>
    </tr>
@else
    <tr>
        <th colspan="5" class="text-center py-5">
            @if (request()->get('search'))
                <a href="{{ route($rnm . '.create') }}" class="btn btn-primary">Create a {{ $btnm }}</a>
            @else
                <p>There is no {{ $btnm }}.</p>
            @endif
        </th>
    </tr>
@endif
