@if ($invoices->count())
    @foreach ($invoices as $invoice)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $invoice->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $invoice->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $invoice->getImage('image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href">
                <a href="{{ route($rnm . '.edit', $invoice->id) }}"
                    class="text-primary fw-bold">{{ $invoice->name }}</a>
            </td>
            <td>
                {{ $invoice->project_name }}
            </td>
            <td>
                {{ $invoice->user_name }}
            </td>
            <td>
                <div class="d-flex">
                    {{ getPrice($invoice->total) }} <form name="download" method="POST"
                        action="{{ route('invoices.download', $invoice->id) }}" class="ms-2">
                        @csrf
                        <a class="btn btn-sm btn-success" href=""
                            onClick="event.preventDefault();
                                                this.closest('form').submit();">
                            <i class="bi bi-cloud-download-fill"></i>
                        </a>
                    </form>
                </div>
            </td>
            <td>

                <span
                    class="badge bg-{{ $invoice->status == 'Active' ? 'success' : 'danger' }}">{{ $invoice->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="4">
            @if ($invoices->hasPages())
                {{ $invoices->links() }}
            @endif
        </td>
        <td>
            @if ($invoices->hasPages())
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
