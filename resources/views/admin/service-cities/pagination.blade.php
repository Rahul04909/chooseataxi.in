@if ($serviceCities->count())
    @foreach ($serviceCities as $serviceCity)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $serviceCity->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $serviceCity->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $serviceCity->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $serviceCity->id) }}">
                <span class="text-primary fw-bold">{{ $serviceCity->name }}</span>
            </td>
            <td>
                {{ $serviceCity->position }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $serviceCity->status == 'Active' ? 'success' : 'danger' }}">{{ $serviceCity->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($serviceCities->hasPages())
                {{ $serviceCities->links() }}
            @endif
        </td>
        <td>
            @if ($serviceCities->hasPages())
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
