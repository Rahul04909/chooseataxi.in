@if ($mediaCentres->count())
    @foreach ($mediaCentres as $mediaCentre)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $mediaCentre->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $mediaCentre->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $mediaCentre->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $mediaCentre->id) }}">
                <span class="text-primary fw-bold">{{ $mediaCentre->name }}</span>
            </td>
            <td>
                {{ $mediaCentre->position }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $mediaCentre->status == 'Active' ? 'success' : 'danger' }}">{{ $mediaCentre->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="5">
            @if ($mediaCentres->hasPages())
                {{ $mediaCentres->links() }}
            @endif
        </td>
        <td>
            @if ($mediaCentres->hasPages())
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
