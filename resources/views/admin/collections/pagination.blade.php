@if ($collections->count())
    @foreach ($collections as $collection)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $collection->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $collection->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $collection->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td>
                <a href="{{ route($rnm . '.edit', $collection->id) }}"
                    class="text-primary fw-bold">{{ $collection->menu_name }}</a>
            </td>
            <td>
                {{ @$collection->parentCollection->name }}
            </td>
            <td>
                {{ $collection->position }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $collection->status == 'Active' ? 'success' : 'danger' }}">{{ $collection->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="4">
            @if ($collections->hasPages())
                {{ $collections->links() }}
            @endif
        </td>
        <td>
            @if ($collections->hasPages())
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
        <th colspan="7" class="text-center py-5">
            @if (request()->get('search'))
                <a href="{{ route($rnm . '.create') }}" class="btn btn-primary">Create a {{ $btnm }}</a>
            @else
                <p>There is no {{ $btnm }}.</p>
            @endif
        </th>
    </tr>
@endif
