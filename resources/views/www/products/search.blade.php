<div class="border-start border-5 border-primary ps-4">
    <h3 class="text-body h3  mb-2">Trip: {{ $inputs->type }}
    </h3>
</div>
<div class="row gy-2" id="trip-timing">
    <div class="col-12">
        <span class="badge bg-danger"><i class="bi bi-taxi-front"></i> Pickup:</span> <span>
            <b>{{ $inputs->pickup }}</b>
        </span>
    </div>
    @if ($inputs->trip == '1' || $inputs->trip == '2' || $inputs->trip == '4')
        @foreach ($inputs->drops as $drop)
            <div class="col-12">
                <span class="badge bg-{{ $loop->last ? 'success' : 'warning' }}"><i class="bi bi-pin-map"></i>
                    {{ $loop->last ? 'Drop' : 'Stop' }}:</span>
                <span>
                    <b>{{ $drop }}</b>
                </span>
            </div>
        @endforeach
    @else
        <div class="col-12">
            <span class="badge bg-success"><i class="bi bi-pin-map"></i> City:</span> <span>
                <b>{{ $inputs->city . ' (' . $inputs->package . ')' }}</b>
            </span>
        </div>
    @endif
    @isset($date)
        <div class="col-6 col-sm-{{ !in_array($inputs->trip, ['1', '4']) ? '3' : '6' }}">
            <label for=""><b>Start date</b></label>
            <input type="date" name="start_date"class="form-control set-date shadow-none" placeholder="Start date"
                value="{{ $inputs->start_date }}" min="{{ date('Y-m-d') }}" />
        </div>
        <div class="col-6 col-sm-{{ !in_array($inputs->trip, ['1', '4']) ? '3' : '6' }}">
            <label for=""><b>Start time</b></label>
            <input type="time" name="start_time"class="form-control set-date shadow-none"
                value="{{ $inputs->start_time }}" placeholder="Start time" />
        </div>
        @if (!in_array($inputs->trip, ['1', '4']))
            <div class="col-6 col-sm-3">
                <label for=""><b>End date</b></label>
                <input type="date" name="end_date"class="form-control set-date shadow-none" placeholder="End date"
                    value="{{ $inputs->end_date }}" min="{{ date('Y-m-d') }}" />
            </div>
            <div class="col-6 col-sm-3">
                <label for=""><b>End time</b></label>
                <input type="time" name="end_time"class="form-control set-date shadow-none"
                    value="{{ $inputs->end_time }}" placeholder="End time" />
            </div>
        @endif
    @endisset
</div>
