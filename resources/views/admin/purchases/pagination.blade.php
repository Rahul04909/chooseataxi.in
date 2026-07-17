@if ($purchases->count())
    @foreach ($purchases as $purchase)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $purchase->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $purchase->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $purchase->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $purchase->id) }}">
                <span class="text-primary fw-bold">{{ $purchase->name }}</span>
            </td>
            <td>
                {{ $purchase->position }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $purchase->status == 'Active' ? 'success' : 'danger' }}">{{ $purchase->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($purchases->hasPages())
                {{ $purchases->links() }}
            @endif
        </td>
        <td>
            @if ($purchases->hasPages())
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
