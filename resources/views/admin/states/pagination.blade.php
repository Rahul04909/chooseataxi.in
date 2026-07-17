@if ($states->count())
    @foreach ($states as $state)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $state->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $state->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $state->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $state->id) }}">
                <span class="text-primary fw-bold">{{ $state->name }}</span>
            </td>
            <td>
                {{ @$state->country->name }}
            </td>
            <td>
                {{ implode(', ', $state->collections->pluck('name')->toArray()) }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $state->status == 'Active' ? 'success' : 'danger' }}">{{ $state->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="3">
            @if ($states->hasPages())
                {{ $states->links() }}
            @endif
        </td>
        <td>
            @if ($states->hasPages())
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
