@if ($pages->count())
    @foreach ($pages as $page)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $page->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $page->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $page->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td>
                <a href="{{ route($rnm . '.edit', $page->id) }}" class="text-primary fw-bold">{{ $page->name }}</a>
            </td>
            <td>
                {{ $page->tag }}
            </td>
            <td>

                <span class="badge bg-{{ $page->status == 'Active' ? 'success' : 'danger' }}">{{ $page->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($pages->hasPages())
                {{ $pages->links() }}
            @endif
        </td>
        <td>
            @if ($pages->hasPages())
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
