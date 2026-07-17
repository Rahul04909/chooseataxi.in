@if ($enquiries->count())
    @foreach ($enquiries as $enquiry)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $enquiry->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $enquiry->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $enquiry->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $enquiry->id) }}">
                <span class="text-primary fw-bold">{{ $enquiry->user_name }}</span>
            </td>
            <td>
                {{ $enquiry->user_email }}
            </td>
            <td>
                {{ $enquiry->user_phone_code . ' ' . $enquiry->user_phone }}
            </td>
            <td>
                {{ $enquiry->type }}
            </td>
            <td>
                <span
                    class="badge bg-{{ $enquiry->status == 'Active' ? 'success' : 'danger' }}">{{ $enquiry->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($enquiries->hasPages())
                {{ $enquiries->links() }}
            @endif
        </td>
        <td>
            @if ($enquiries->hasPages())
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
