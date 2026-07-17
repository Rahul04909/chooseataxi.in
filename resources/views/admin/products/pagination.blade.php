@if ($products->count())
    @foreach ($products as $product)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $product->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $product->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $product->getImage('images', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td>
                <a class="text-primary fw-bold"
                    href="{{ route($rnm . '.edit', $product->id) }}">{{ $product->menu_name }}</a>
            </td>

            <td>
                {{ implode(', ', $product->collections->pluck('name')->toArray()) }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $product->status == 'Active' ? 'success' : 'danger' }}">{{ $product->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($products->hasPages())
                {{ $products->links() }}
            @endif
        </td>
        <td>
            @if ($products->hasPages())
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
