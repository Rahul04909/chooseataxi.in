@extends('emails.mail')

@section('content')

<tr>
    <td align="left" colspan="2">
        <p style="margin:5px 15px 0 15px;line-height:24px;font-size:15px;color:#585858!important;letter-spacing:.5px">
            Dear <b>{{$order->name}}</b>,<br><br>
            Thank you for placing your <span class="il">order</span> with Helpingme. Your order has now been cancelled.
            <br><br>
            In case you require any further assistance, please feel free to share your issues or concerns at <a
                href="mailto:{{env('MAIL_FROM_ADDRESS')}}" style="color:#45c0dc"
                target="_blank">{{env('MAIL_FROM_ADDRESS')}}</a> We would be happy to help you!
        </p>
        <p style="margin:5px 15px 0 15px;line-height:24px;font-size:15px;color:#585858!important;letter-spacing:.5px">
        </p>
    </td>
</tr>

<tr>
    <td align="center" colspan="2">
        <h4
            style="border-bottom:1px solid #ccc;padding-bottom:20px;margin-bottom:0;border-top:1px solid #ccc;padding-top:20px">
            Products Details</h4>
    </td>
</tr>

@if ($order->cart)
@foreach ($order->cart as $item)
@php
    $attributes = json_decode($item->attributes, true);
    $conditions = json_decode($item->conditions, true);
    $discountValue = 0;
    if(count($conditions)){
        foreach ($conditions as $condition) {
            $discountValue += $condition['parsedRawValue'];
        }
    }

    $product = $item->product;
@endphp
<tr>
    <td align="center" style="padding:0px;border-right:1px solid #ccc;width:30%">
        <span>
            @if($product->getMedia('gallery')->count())
            <img src="{{$product->getMedia('gallery')[0]->getUrl()}}" style="width:80%"></span>
        @endif
    </td>
    <td align="left" style="padding:20px;width:70%">
        <span style="font-size:15px;color:#585858;margin-top:0;padding:5px 0;display:block"><span
                class="il">Order</span> No: <b> {{$order->order_no}}</b> </span> <span
            style="font-size:15px;color:#585858;margin-top:0;padding:5px 0;display:block">Product Name: <b
                style="font-size:14px;line-height:21px">{{$item->name}}<br>
            @isset ($attributes['weight'])
            <br>Weight: {{$attributes['weight']}}g
            @endisset
            
            @isset ($attributes['options'])
                @foreach ($attributes['options'] as $attribute)
                    <br>{{$attribute['name'] .': '.$attribute['value']}}
                @endforeach
            @endisset</b></span>
        <span style="font-size:15px;color:#585858;margin-top:0;padding:5px 0;display:block">Price: <b>Rs.
                {{$item->price - $discountValue}} </b> </span>
        <span style="font-size:15px;color:#585858;margin-top:0;padding:5px 0;display:block">Quantity:
            <b>{{$item->quantity}}</b></span>
        @if ($order->payment_mode == "Online")
        <span style="font-size:15px;color:#585858;margin-top:0;padding:5px 0;display:block">Nature of
            Transaction: <b> {{$order->payment_mode}}</b></span>
        @endif

    </td>
</tr>
@endforeach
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
        <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Product
            Price: <span style="font-size:15px;color:#585858;margin-top:0;float:right"> Rs. {{$order->subtotal}}
            </span></span>
        <span
            style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Shipping:
            <span style="font-size:15px;color:#585858;margin-top:0;float:right"> Rs. {{$order->shipping}} </span></span>

        <span
            style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block">Discount:
            <span style="font-size:15px;color:#585858;margin-top:0;float:right"> Rs. {{$order->discount}} </span></span>

        <span style="font-size:15px;color:#585858;margin-top:0;letter-spacing:.5px;padding:5px 0;display:block"><span
                class="il">Order</span> Total: <span style="font-size:15px;color:#585858;margin-top:0;float:right"> Rs.
                {{$order->total}} </span></span>
        <p>*All the above prices are including GST</p>
    </td>
</tr>
@endsection