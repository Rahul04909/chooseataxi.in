@if ($cities->count())
    @foreach ($cities as $city)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $city->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $city->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $city->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $city->id) }}">
                <span class="text-primary fw-bold">{{ $city->name }}</span>
            </td>
            <td>
                {{ @$city->state->name }}
            </td>
            <td>
                {{ implode(', ', $city->collections->pluck('name')->toArray()) }}
            </td>
            <td>

                <span class="badge bg-{{ $city->status == 'Active' ? 'success' : 'danger' }}">{{ $city->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="3">
            @if ($cities->hasPages())
                {{ $cities->links() }}
            @endif
        </td>
        <td>
            @if ($cities->hasPages())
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
