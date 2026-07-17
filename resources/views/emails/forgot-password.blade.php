@extends('emails.mail')

@section('content')
    <tr>
        <td colspan="2" style="padding: 10px;">
            <p>Dear {{ $user->first_name }},</p>
            <br>
            <p>We've received a request to reset your {{ config('app.name') }} password.</p>
            <h3>To reset your password, please click the following link:</h3>
            <a href="{{ url('') . '/reset-password/' . $user->token }}">{{ url('') . '/reset-password/' . $user->token }}</a>
        </td>
    </tr>
@endsection
