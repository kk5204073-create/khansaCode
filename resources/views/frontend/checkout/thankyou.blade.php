@extends('frontend.layout.pop')
 
@section('content')
<h2>Thank You for Your Order!</h2>
<p>Order ID: {{ $order->id }}</p>
<p>Name: {{ $order->customer_name }}</p>
<p>Total Amount: ${{ $order->total_amount }}</p>
<p>Status: {{ $order->status }}</p>
 
<h4>Ordered Items:</h4>
<ul>
@foreach($order->items as $item)
    <li>{{ $item['heading'] }} x {{ $item['quantity'] }} = ${{ $item['price'] * $item['quantity'] }}</li>
@endforeach
</ul>
@endsection
