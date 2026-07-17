@if ($medicalProcedures->count())
    @foreach ($medicalProcedures as $medicalProcedure)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $medicalProcedure->id }}"
                    class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $medicalProcedure->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $medicalProcedure->getImage('images', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td>
                <a class="text-primary fw-bold"
                    href="{{ route($rnm . '.edit', $medicalProcedure->id) }}">{{ $medicalProcedure->name }}</a>
            </td>

            <td>
                {{ $medicalProcedure->position }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $medicalProcedure->status == 'Active' ? 'success' : 'danger' }}">{{ $medicalProcedure->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($medicalProcedures->hasPages())
                {{ $medicalProcedures->links() }}
            @endif
        </td>
        <td>
            @if ($medicalProcedures->hasPages())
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
