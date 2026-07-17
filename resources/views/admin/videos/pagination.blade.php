@if ($videos->count())
    @foreach ($videos as $video)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $video->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $video->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $video->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $video->id) }}">
                <span class="text-primary fw-bold">{{ $video->name }}</span>
            </td>
            <td>
                {{ $video->position }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $video->status == 'Active' ? 'success' : 'danger' }}">{{ $video->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($videos->hasPages())
                {{ $videos->links() }}
            @endif
        </td>
        <td>
            @if ($videos->hasPages())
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
