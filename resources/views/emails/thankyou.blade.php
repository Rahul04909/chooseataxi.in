@extends('emails.mail')

@section('content')
    <tr>
        <td colspan="2" style="padding: 10px;">
            <p>Dear {{ $enquiry->first_name }},</p>
            <br>
            <p>Thank you enquiry on {{ env('APP_NAME') }}</p>
            <h3>Our team will be contact you sonn..</h3>
        </td>
    </tr>
@endsection
