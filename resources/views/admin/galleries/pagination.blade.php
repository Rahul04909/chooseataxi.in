@if ($galleries->count())
    @foreach ($galleries as $gallery)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $gallery->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $gallery->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $gallery->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $gallery->id) }}">
                <span class="text-primary fw-bold">{{ $gallery->name }}</span>
            </td>

            <td>
                {{ $gallery->position }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $gallery->status == 'Active' ? 'success' : 'danger' }}">{{ $gallery->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="5">
            @if ($galleries->hasPages())
                {{ $galleries->links() }}
            @endif
        </td>
        <td>
            @if ($galleries->hasPages())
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
        <th colspan="8" class="text-center py-5">
            @if (request()->get('search'))
                <a href="{{ route($rnm . '.create') }}" class="btn btn-primary">Create a {{ $btnm }}</a>
            @else
                <p>There is no {{ $btnm }}.</p>
            @endif
        </th>
    </tr>
@endif
