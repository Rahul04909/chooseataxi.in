@extends('emails.mail')

@section('content')
    <tr>
        <td colspan="2" style="text-align:center;">
            <h4
                style="border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding-bottom:20px;padding-top:20px;margin-bottom:0;margin-top:0">
                Booking Details</h4>
        </td>
    </tr>

    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Name:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->name }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Email:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->email }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Phone:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->phone }}</span>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="text-align:center;">
            <h4
                style="border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding-bottom:20px;padding-top:20px;margin-bottom:0;margin-top:0">
                Trip Details</h4>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Booking
                Status:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->status }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Type:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->type }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Pickup:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->pickup }}</span>
        </td>
    </tr>
    @if (in_array($order->type, ['One Way Trip', 'Round Trip', 'Airport Transfer']))
        @foreach ($order->drop as $drop)
            <tr>
                <td align="left" style="padding:7px">
                    <span
                        style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $loop->last ? 'Drop' : 'Stop' }}
                    </span>
                </td>
                <td align="left" style="padding:7px">
                    <span
                        style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $drop->drop }}</span>
                </td>
            </tr>
        @endforeach
    @else
        <tr>
            <td align="left" style="padding:7px">
                <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">City:
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->city . ' (' . $order->package . ')' }}</span>
            </td>
        </tr>
    @endif
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Start
                trip:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->start_time->format('h:i A') . ' @ ' . $order->start_date->format('j M, Y') }}</span>
        </td>
    </tr>
    @if (in_array($order->type, ['Local / Rental Trip', 'Round Trip']))
        <tr>
            <td align="left" style="padding:7px">
                <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">End
                    trip:
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->end_time->format('h:i A') . ' @ ' . $order->end_date->format('j M, Y') }}</span>
            </td>
        </tr>
    @endif

    <tr>
        <td colspan="2" style="text-align:center;">
            <h4
                style="border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding-bottom:20px;padding-top:20px;margin-bottom:0;margin-top:0">
                Cab Details</h4>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0"><img
                    src="{{ $order->image }}" style="width:100%" alt="{{ $order->name }}">
            </span>
        </td>
        <td align="left">
            <table>
                <tbody>
                    <tr>
                        <td style="padding:2px" colspan="2">
                            <span
                                style="font-size:18px;color:#000;margin-top:0;letter-spacing:.5px;padding:5px 0; font-weight:bold">{{ $order->product_name }}</span>
                        </td>
                    </tr>

                </tbody>
            </table>
        </td>
    </tr>
    @empty(!$order->distnace)
        <tr>
            <td align="left" style="padding:7px">
                <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Total
                    kms:
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->distnace }}</span>
            </td>
        </tr>
    @endempty
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Extra
                price / KM
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">
                {{ getAmount($order->extra_per_km) }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Toll:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->toll }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Tax:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->tax }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Parking:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->parking }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Night
                charges:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->night_charges }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Driver
                allowance:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->driver_allowance }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:2px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">No.
                of
                seats:
            </span>
        </td>
        <td align="left" style="padding:2px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->total_seats }}
                Seats</span>
        </td>
    </tr>

    @empty(!$order->cancellation)
        <tr>
            <td align="left" style="padding:7px">
                <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Cancellation:
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->cancellation }}</span>
            </td>
        </tr>
    @endempty
    <tr>
        <td colspan="2" style="text-align:center;">
            <h4
                style="border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding-bottom:20px;padding-top:20px;margin-bottom:0;margin-top:0">
                Payment Details</h4>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Payment Mode:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ $order->payment_mode }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Subtotal:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ getAmount($order->subtotal) }}</span>
        </td>
    </tr>
    @if ($order->paid_amount)
        <tr>
            <td align="left" style="padding:7px">
                <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Paid Amount
                    ({{ $order->payment_mode }}):
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ getAmount($order->paid_amount) }}</span>
            </td>
        </tr>
    @endif
    @empty(!$order->discount)
        <tr>
            <td align="left" style="padding:7px">
                <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Discount:
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ getAmount($order->discount) }}</span>
            </td>
        </tr>
    @endempty
    @empty(!$order->coupon_discount)
        <tr>
            <td align="left" style="padding:7px">
                <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Coupon Discount:
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ getAmount($order->coupon_discount) }}</span>
            </td>
        </tr>
    @endempty
    @empty(!$order->gst_charge)
        <tr>
            <td align="left" style="padding:7px">
                <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">GST
                    ({{ $order->gst_charge }}%)
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ getAmount($order->gst_charge) }}</span>
            </td>
        </tr>
    @endempty
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Total Amount:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ getAmount($order->total) }}</span>
        </td>
    </tr>
    @if ($order->due_amount)
        <tr>
            <td align="left" style="padding:7px">
                <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Payable Amount:
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span
                    style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">{{ getAmount($order->due_amount) }}</span>
            </td>
        </tr>
    @endif

    @empty(!strip_tags($order->description))
        <tr>
            <td align="left" style="padding:7px">
                <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">Terms
                    & Conditons:
                </span>
            </td>
            <td align="left" style="padding:7px">
                <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0">
                    {!! $order->description !!}</span>
            </td>
        </tr>
    @endempty

@endsection
