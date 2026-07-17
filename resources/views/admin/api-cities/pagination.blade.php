@if ($apiCities->count())
    @foreach ($apiCities as $apiCity)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $apiCity->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $apiCity->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $apiCity->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $apiCity->id) }}">
                <span class="text-primary fw-bold">{{ $apiCity->name }}</span>
            </td>
            <td>
                {{ $apiCity->is_pickup == 1 ? 'Yes' : 'No' }}
            </td>
            <td>
                {{ $apiCity->is_drop == 1 ? 'Yes' : 'No' }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $apiCity->status == 'Active' ? 'success' : 'danger' }}">{{ $apiCity->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($apiCities->hasPages())
                {{ $apiCities->links() }}
            @endif
        </td>
        <td>
            @if ($apiCities->hasPages())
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
