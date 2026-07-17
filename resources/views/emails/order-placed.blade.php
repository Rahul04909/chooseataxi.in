@extends('emails.mail')
@php
    use Carbon\Carbon;
@endphp
@section('content')

    <tr>
        <td align="left" colspan="2">
            <p style="margin:5px 15px 0 15px;line-height:24px;font-size:15px;color:#585858!important;letter-spacing:.5px">
                Dear <b>{{ $order->first_name }}</b>,<br><br>
                Thank you for booking your <span class="il">order</span> with {{ env('APP_NAME') }}.

                <br><br>
                In case you require any further assistance, please feel free to connect with us <a
                    href="mailto:{{ env('MAIL_FROM_ADDRESS') }}" style="color:#45c0dc"
                    target="_blank">{{ env('MAIL_FROM_ADDRESS') }}</a> We would be happy to help you!
            </p>
            <p style="margin:5px 15px 0 15px;line-height:24px;font-size:15px;color:#585858!important;letter-spacing:.5px">
            </p>
        </td>
    </tr>

    <tr>
        <td align="center" colspan="2">
            <h4
                style="border-bottom:1px solid #ccc;padding-bottom:20px;margin-bottom:0;border-top:1px solid #ccc;padding-top:20px">
                Trip Details</h4>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Name:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $order->name }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Email
                ID:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $order->email }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Phone:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $order->phone }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Trip
                ID:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $order->order_no }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Start
                Date & Time:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ Carbon::parse($order->start_date)->format('M d, Y') . ' @ ' . Carbon::parse($order->start_time)->format('h:i A') }}</span>
        </td>
    </tr>
    @if ($order->type == 'Round Trip')
        <tr>
            <td align="left" style="padding:7px">
                <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">End
                    Date & Time:
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ Carbon::parse($order->end_date)->format('M d, Y') . ' @ ' . Carbon::parse($order->end_time)->format('h:i A') }}</span>
            </td>
        </tr>
        <tr>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Total
                    Days:
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $order->total_days }}</span>
            </td>
        </tr>
    @endif
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Trip
                Type:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $order->type }}</span>
        </td>
    </tr>
    @if ($order->type == 'Local Trip')
        <tr>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Package:
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $order->package }}</span>
            </td>
        </tr>
    @else
        <tr>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Pickup
                    Address:
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $order->pickup }}</span>
            </td>
        </tr>
    @empty(!$order->drop)
        @foreach ($order->drop as $key => $location)
            <tr>
                <td align="left" style="padding:7px">
                    <span
                        style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $order->drop[count($order->drop) - 1] == $location ? 'Drop' : 'Stop' }}
                        Address:
                    </span>
                </td>
                <td align="left" style="padding:7px">
                    <span
                        style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $location }}</span>
                </td>
            </tr>
        @endforeach
    @endempty
@endif
<tr>
    <td align="left" style="padding:7px">
        <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Parking:
        </span>
    </td>
    <td align="left" style="padding:7px">
        <span
            style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Extra</span>
    </td>
</tr>
<tr>
    <td align="left" style="padding:7px">
        <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Toll:
        </span>
    </td>
    <td align="left" style="padding:7px">
        <span
            style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $order->toll }}</span>
    </td>
</tr>
<tr>
    <td align="left" style="padding:7px">
        <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Tax:
        </span>
    </td>
    <td align="left" style="padding:7px">
        <span
            style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $order->tax }}</span>
    </td>
</tr>

@if ($order->total_kms)
    <tr>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Total
                KMs:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $order->total_kms }}</span>
        </td>
    </tr>
@endif
@if ($order->compare_at_price)
    <tr>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Extra
                Price Per Km:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $order->compare_at_price }}</span>
        </td>
    </tr>
@endif
<tr>
    <td align="center" colspan="2">
        <h4
            style="border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding-bottom:20px;padding-top:20px;margin-bottom:0;margin-top:0">
            Price Details</h4>
    </td>
</tr>

<tr>
    <td colspan="2" align="left" style="padding:20px">
        <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Total
            Amount: <span style="font-size:15px;color:#585858;margin-top:0;float:right"> Rs.
                {{ @$order->customer_billing->total }}
            </span></span>
        <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Paid
            Amount:
            <span style="font-size:15px;color:#585858;margin-top:0;float:right"> Rs.
                {{ @$order->customer_billing->paid_amount }}
            </span></span>

        <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block"><span
                class="il">Payable</span> Amount (Due Fare): <span
                style="font-size:15px;color:#585858;margin-top:0;float:right">
                Rs.
                {{ @$order->customer_billing->due_amount }} </span></span>
        {{-- <p>*All the above prices are including GST</p> --}}
    </td>
</tr>
@endsection
