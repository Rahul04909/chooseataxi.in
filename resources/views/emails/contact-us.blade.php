@extends('emails.mail')

@section('content')
    <tr>
        <td colspan="2" style="text-align:center;">
            <h4
                style="border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding-bottom:20px;padding-top:20px;margin-bottom:0;margin-top:0">
                Enquiry Details</h4>
        </td>
    </tr>

    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Name:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $enquiry->name }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Email:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $enquiry->email }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Phone:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $enquiry->phone }}</span>
        </td>
    </tr>
    <tr>
        <td align="left" style="padding:7px">
            <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Message:
            </span>
        </td>
        <td align="left" style="padding:7px">
            <span
                style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">{{ $enquiry->message }}</span>
        </td>
    </tr>
@endsection
