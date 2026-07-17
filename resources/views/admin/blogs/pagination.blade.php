@if ($blogs->count())
    @foreach ($blogs as $blog)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $blog->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $blog->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $blog->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $blog->id) }}">
                <span class="text-primary fw-bold">{{ $blog->name }}</span>
            </td>
            <td>
                {{ $blog->position }}
            </td>
            <td>

                <span class="badge bg-{{ $blog->status == 'Active' ? 'success' : 'danger' }}">{{ $blog->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($blogs->hasPages())
                {{ $blogs->links() }}
            @endif
        </td>
        <td>
            @if ($blogs->hasPages())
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
