@if ($currencies->count())
    @foreach ($currencies as $currency)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $currency->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $currency->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $currency->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $currency->id) }}">
                <span class="text-primary fw-bold">{{ $currency->name }}</span>
            </td>
            <td>
                {{ $currency->code }}
            </td>
            <td>
                {{ $currency->exchange_rate }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $currency->status == 'Active' ? 'success' : 'danger' }}">{{ $currency->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="3">
            @if ($currencies->hasPages())
                {{ $currencies->links() }}
            @endif
        </td>
        <td>
            @if ($currencies->hasPages())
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
        <th colspan="6" class="text-center py-5">
            @if (request()->get('search'))
                <a href="{{ route($rnm . '.create') }}" class="btn btn-primary">Create a {{ $btnm }}</a>
            @else
                <p>There is no {{ $btnm }}.</p>
            @endif
        </th>
    </tr>
@endif
