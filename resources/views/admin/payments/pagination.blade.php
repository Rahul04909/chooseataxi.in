@if ($payments->count())
    @foreach ($payments as $payment)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $payment->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route('users.edit', $payment->user_id) }}">
                <span class="text-primary fw-bold">{{ @$payment->user->name }}</span>
            </td>
            <td class="non-href" data-url="{{ $payment->order_id?route('orders.edit', $payment->order_id):'#' }}">
                <span class="text-primary fw-bold">{{ @$payment->order->order_no }}</span>
            </td>
            <td>
                {{ $payment->type }}
            </td>
            <td>
                {{ $payment->amount }}
            </td>
            <td>
                {{ $payment->payment_id }}
            </td>
            <td>
                {{ $payment->payment_order_id }}
            </td>
            <td>
                <span
                    class="badge bg-{{ $payment->status == 'Active' ? 'success' : 'danger' }}">{{ $payment->status }}</span>
            </td>
            <td>
                {{ $payment->created_at->format('h:i A @ j M, Y') }}
            </td>
            <td>
                {{ $payment->updated_at->format('h:i A @ j M, Y') }}
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="7">
            @if ($payments->hasPages())
                {{ $payments->links() }}
            @endif
        </td>
        <td>
            @if ($payments->hasPages())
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
        <th colspan="10" class="text-center py-5">
            @if (request()->get('search'))
                <p>There is no {{ $btnm }}.</p>
            @endif
        </th>
    </tr>
@endif
