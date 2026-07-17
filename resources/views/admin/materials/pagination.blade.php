@if ($materials->count())
    @foreach ($materials as $material)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $material->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $material->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $material->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $material->id) }}">
                <span class="text-primary fw-bold">{{ $material->name }}</span>
            </td>
            <td>
                {{ $material->position }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $material->status == 'Active' ? 'success' : 'danger' }}">{{ $material->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($materials->hasPages())
                {{ $materials->links() }}
            @endif
        </td>
        <td>
            @if ($materials->hasPages())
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
