@if ($doctors->count())
    @foreach ($doctors as $doctor)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $doctor->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $doctor->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $doctor->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $doctor->id) }}">
                <span class="text-primary fw-bold">{{ $doctor->name }}</span>
            </td>
            <td>
                {{ $doctor->position }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $doctor->status == 'Active' ? 'success' : 'danger' }}">{{ $doctor->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($doctors->hasPages())
                {{ $doctors->links() }}
            @endif
        </td>
        <td>
            @if ($doctors->hasPages())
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
