@if ($productInventories->count())
    @foreach ($productInventories as $productInventory)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $productInventory->id }}"
                    class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $productInventory->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $productInventory->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $productInventory->id) }}">
                <span class="text-primary fw-bold">{{ $productInventory->name }}</span>
            </td>
            <td>
                {{ $productInventory->position }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $productInventory->status == 'Active' ? 'success' : 'danger' }}">{{ $productInventory->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($productInventories->hasPages())
                {{ $productInventories->links() }}
            @endif
        </td>
        <td>
            @if ($productInventories->hasPages())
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
