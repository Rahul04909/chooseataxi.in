@if ($projects->count())
    @foreach ($projects as $project)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $project->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $project->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $project->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td>
                <a href="{{ route($rnm . '.edit', $project->id) }}"
                    class="text-primary fw-bold">{{ $project->name }}</a>
            </td>
            <td>
                {{ $project->user_name }}
            </td>
            <td>
                {{ $project->user_phone }}
            </td>
            <td>
                {{ getPrice($project->total_cost) }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $project->status == 'Active' ? 'success' : 'danger' }}">{{ $project->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($projects->hasPages())
                {{ $projects->links() }}
            @endif
        </td>
        <td>
            @if ($projects->hasPages())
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
        <th colspan="7" class="text-center py-5">
            @if (request()->get('search'))
                <a href="{{ route($rnm . '.create') }}" class="btn btn-primary">Create a {{ $btnm }}</a>
            @else
                <p>There is no {{ $btnm }}.</p>
            @endif
        </th>
    </tr>
@endif
