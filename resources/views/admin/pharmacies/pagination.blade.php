@if ($pharmacies->count())
    @foreach ($pharmacies as $pharmacy)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $pharmacy->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $pharmacy->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $pharmacy->getImage('images', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td>
                <a class="text-primary fw-bold"
                    href="{{ route($rnm . '.edit', $pharmacy->id) }}">{{ $pharmacy->name }}</a>
            </td>

            <td>
                {{ $pharmacy->position }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $pharmacy->status == 'Active' ? 'success' : 'danger' }}">{{ $pharmacy->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($pharmacies->hasPages())
                {{ $pharmacies->links() }}
            @endif
        </td>
        <td>
            @if ($pharmacies->hasPages())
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
