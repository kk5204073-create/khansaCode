@extends('frontend.layout.pop')
 
@section('content')
<h2>Checkout</h2>
 
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
 
@if($cart)
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @php $grandTotal = 0; @endphp
        @foreach($cart as $item)
            @php $total = $item['price'] * $item['quantity']; $grandTotal += $total; @endphp
            <tr>
                <td>{{ $item['heading'] }}</td>
                <td>{{ $item['quantity'] }}</td>
                <td>${{ $item['price'] }}</td>
                <td>${{ $total }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
 
<h3>Grand Total: ${{ $grandTotal }}</h3>
 
<form action="{{ route('checkout.store') }}" method="POST">
    @csrf
    <div class="mb-2">
        <label>Name</label>
        <input type="text" name="customer_name" class="form-control" required>
    </div>
    <div class="mb-2">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-2">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" required>
    </div>
    <div class="mb-2">
        <label>Address</label>
        <textarea name="address" class="form-control" required></textarea>
    </div>
    <button class="btn btn-success">Place Order</button>
</form>
 
@endif
@endsection
