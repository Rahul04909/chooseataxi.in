@if ($frequentlyAskedQuestions->count())
    @foreach ($frequentlyAskedQuestions as $frequentlyAskedQuestion)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $frequentlyAskedQuestion->id }}"
                    class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $frequentlyAskedQuestion->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $frequentlyAskedQuestion->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $frequentlyAskedQuestion->id) }}">
                <span class="text-primary fw-bold">{{ $frequentlyAskedQuestion->question }}</span>
            </td>
            <td>
                {{ $frequentlyAskedQuestion->position }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $frequentlyAskedQuestion->status == 'Active' ? 'success' : 'danger' }}">{{ $frequentlyAskedQuestion->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="2">
            @if ($frequentlyAskedQuestions->hasPages())
                {{ $frequentlyAskedQuestions->links() }}
            @endif
        </td>
        <td>
            @if ($frequentlyAskedQuestions->hasPages())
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
