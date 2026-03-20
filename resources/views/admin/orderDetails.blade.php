@extends('layouts.app')

@section('content')

<div class="container" style="margin-top:150px;">

<h2>Order Details</h2>

<table class="table table-bordered">

<tr>
<th>Customer Name</th>
<td>{{ $order->name }}</td>
</tr>

<tr>
<th>Phone</th>
<td>{{ $order->phone }}</td>
</tr>

<tr>
<th>Email</th>
<td>{{ $order->email }}</td>
</tr>

<tr>
<th>Store Name</th>
<td>{{ $order->storeName }}</td>
</tr>

<tr>
<th>Address</th>
<td>{{ $order->address }}</td>
</tr>

<tr>
<th>Products</th>
<td>
<b>Name:</b> {{ $order->productName }} <br>
<b>Qty:</b> {{ $order->productQty }}
</td>
</tr>

<tr>
<th>Status</th>
<td>
@if($order->status == "Pending")

<span class="badge bg-warning">Pending</span>

@else

<span class="badge bg-success">Delivered</span>

@endif
</td>
</tr>

</table>

<a href="{{ route('admin.orders') }}" class="btn btn-secondary">
Back
</a>

</div>

@endsection
