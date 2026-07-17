@if ($sliders->count())
    @foreach ($sliders as $slider)
        <tr>
            <td class="text-center" width="10%"><input type="checkbox" value="{{ $slider->id }}" class="item-select">
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $slider->id) }}">
                <div class="non-img
                ">
                    <img src="{{ $slider->getImage('sm_image', 'x200') }}" alt="" class="img-fluid" />
                </div>
            </td>
            <td class="non-href" data-url="{{ route($rnm . '.edit', $slider->id) }}">
                <span class="text-primary fw-bold">{{ $slider->name }}</span>
            </td>
            <td>
                {{ $slider->type }}
            </td>
            <td>
                {{ $slider->redirect }}
            </td>
            <td>
                @php
                    $appUrl = config('app.url');
                    switch ($slider->redirect) {
                        case 'Collection':
                            $appUrl .= '/collections/' . @$slider->collection->slug;
                            break;
                        case 'Product':
                            $appUrl .= '/products/' . @$slider->product->slug;
                            break;

                        default:
                            $appUrl = $slider->url;
                            break;
                    }
                @endphp
                <a href="{{ $appUrl }}" target="new">View URL</a>
            </td>
            <td>
                {{ $slider->position }}
            </td>
            <td>

                <span
                    class="badge bg-{{ $slider->status == 'Active' ? 'success' : 'danger' }}">{{ $slider->status }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2">
            <b>{{ $totalRecords }}</b> Records
        </td>
        <td colspan="5">
            @if ($sliders->hasPages())
                {{ $sliders->links() }}
            @endif
        </td>
        <td>
            @if ($sliders->hasPages())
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
        <th colspan="8" class="text-center py-5">
            @if (request()->get('search'))
                <a href="{{ route($rnm . '.create') }}" class="btn btn-primary">Create a {{ $btnm }}</a>
            @else
                <p>There is no {{ $btnm }}.</p>
            @endif
        </th>
    </tr>
@endif
