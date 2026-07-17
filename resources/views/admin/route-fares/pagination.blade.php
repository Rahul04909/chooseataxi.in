@if ($routeFares->count())
    @foreach ($routeFares as $routeFare)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $routeFare->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $routeFare->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $routeFare->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $routeFare->id) }}">
                <span class="text-primary fw-bold">{{ $routeFare->name }}</span>
            </td>
            <td>
                <span class="text-{{ $routeFare->fare > 0 ? 'success' : 'danger' }}">{{ $routeFare->fare }}%</span>
            </td>
            <td>
                {{ implode(', ', $routeFare->collections->pluck('name')->toArray()) }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $routeFare->status == 'Active' ? 'success' : 'danger' }}">{{ $routeFare->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="3">
            @if ($routeFares->hasPages())
                {{ $routeFares->links() }}
            @endif
        </td>
        <td>
            @if ($routeFares->hasPages())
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
