@if ($subscribers->count())
    @foreach ($subscribers as $subscriber)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $subscriber->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $subscriber->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $subscriber->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $subscriber->id) }}">
                <span class="text-primary fw-bold">{{ $subscriber->email }}</span>
            </td>
            <td>

                <span
                    class="badge bg-{{ $subscriber->status == 'Active' ? 'success' : 'danger' }}">{{ $subscriber->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td>
            @if ($subscribers->hasPages())
                {{ $subscribers->links() }}
            @endif
        </td>
        <td>
            @if ($subscribers->hasPages())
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
        <th colspan="4" class="text-center py-5">
            @if (request()->get('search'))
                <a href="{{ route($rnm . '.create') }}" class="btn btn-primary">Create a {{ $btnm }}</a>
            @else
                <p>There is no {{ $btnm }}.</p>
            @endif
        </th>
    </tr>
@endif
