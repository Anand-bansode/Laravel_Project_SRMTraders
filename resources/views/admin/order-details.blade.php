@extends('layouts.app')
@section('content')
<style>
@media (max-width:750px){
.container-fluid{padding-top:280px!important;}
}

.main-content{
background:white;
border-radius:16px;
padding:24px 28px;
box-shadow:0 10px 30px rgba(0,0,0,0.12);
}

.table-bordered th{
background:linear-gradient(135deg,#0d6efd,#0b5ed7);
color:white;
}
</style>

<div class="container-fluid" style="padding-top:170px;">
<div class="row">

@include('partials.sidebar')

<div class="col-md-10 p-4 main-content">
    
    @if(session('success'))
    <div class="alert alert-success mb-4">
        {{ session('success') }}
    </div>
    @endif

    <div class="mb-4">
        <h2 class="mb-2">Order #{{ $order->id }}</h2>
        <div class="d-flex gap-3 align-items-center">
            <p class="text-muted mb-0">
                <i class="far fa-calendar"></i> {{ $order->created_at->format('d M Y, h:i A') }}
            </p>
            <p class="mb-0">
                Status: 
                <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'secondary') }}">
                    {{ ucfirst($order->status ?? 'Pending') }}
                </span>
            </p>
        </div>
    </div>
    <hr class="mb-4">

    <table class="table table-bordered mt-3">
        <tr><th>Name</th><td>{{ $order->name }}</td></tr>
        <tr><th>Phone</th><td>{{ $order->phone }}</td></tr>
        <tr><th>Email</th><td>{{ $order->email }}</td></tr>
        <tr><th>Store</th><td>{{ $order->storeName }}</td></tr>
        <tr><th>Address</th><td>{{ $order->address ?? 'N/A' }}</td></tr>
    </table>

    <h4 class="mt-4">Products</h4>

    <form method="POST" action="{{ route('orders.updateAmounts', $order->id) }}">
        @csrf
        
        @php
            $products = is_array($order->products) ? $order->products : (json_decode($order->products, true) ?? []);
        @endphp

        @if(!empty($products) && is_array($products) && count($products) > 0)
            <table id="productsTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr>
                        <td>{{ $p['name'] ?? 'N/A' }}</td>
                        <td class="qty">{{ $p['quantity'] ?? 0 }}</td>
                        <td>
                            <input type="number" class="form-control price" name="price[]" value="{{ $p['price'] ?? 0 }}" step="0.01" min="0">
                        </td>
                        <td>
                            <input type="number" class="form-control rowTotal" name="rowTotal[]" value="{{ $p['rowTotal'] ?? 0 }}" step="0.01">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No products found</p>
        @endif

    

        <div class="mt-4 p-4 border rounded bg-light">
            <h4 class="mb-3">Update Order Amounts</h4>
            <div class="row g-3">
                <div class="col-md-6">
                    <label>Subtotal</label>
                    <input type="number" name="subTotal" value="{{ $order->subTotal ?? 0 }}" class="form-control" readonly>
                </div>
                <div class="col-md-6">
                    <label>GST (%)</label>
                    <input type="number" name="gst" value="{{ $order->gst ?? 0 }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Delivery Charges</label>
                    <input type="number" name="deliveryCharges" value="{{ $order->deliveryCharges ?? 0 }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Discount</label>
                    <input type="number" name="discount" value="{{ $order->discount ?? 0 }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Total Amount</label>
                    <input type="number" name="totalAmount" value="{{ $order->totalAmount ?? 0 }}" class="form-control" readonly>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">
                💾 Save Amounts
            </button>
        </div>
    </form>
        <a href="/admin/orders" class="btn btn-secondary mt-3">
            ⬅ Back to Orders
        </a>

   <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="btn btn-info mt-3">
    📄 Generate Invoice
</a>


</div>
</div>
</div>

<script>
function recalc(){
    let rows=document.querySelectorAll("#productsTable tbody tr")
    let subTotal=0

    rows.forEach(row=>{
        let qtyText=row.querySelector(".qty").innerText
        let qty=parseFloat(qtyText.replace(/[^0-9.]/g,''))||1
        let price=parseFloat(row.querySelector(".price").value)||0
        let totalInput=row.querySelector(".rowTotal")

        if(!totalInput.dataset.manual){
            let total=qty*price
            totalInput.value=total.toFixed(2)
        }

        subTotal+=parseFloat(totalInput.value)||0
    })

    document.querySelector("input[name='subTotal']").value=subTotal.toFixed(2)

    let gst=parseFloat(document.querySelector("input[name='gst']").value)||0
    let delivery=parseFloat(document.querySelector("input[name='deliveryCharges']").value)||0
    let discount=parseFloat(document.querySelector("input[name='discount']").value)||0

    let gstAmount=(subTotal*gst)/100
    let final=subTotal+gstAmount+delivery-discount

    document.querySelector("input[name='totalAmount']").value=final.toFixed(2)
}

document.querySelectorAll(".price").forEach(inp=>{
    inp.addEventListener("input",()=>{
        inp.closest("tr").querySelector(".rowTotal").dataset.manual=""
        recalc()
    })
})

document.querySelectorAll(".rowTotal").forEach(inp=>{
    inp.addEventListener("input",()=>{
        inp.dataset.manual="true"
        recalc()
    })
})

document.querySelectorAll("input[name='gst'],input[name='deliveryCharges'],input[name='discount']").forEach(inp=>{
    inp.addEventListener("input",recalc)
})

recalc()
</script>

@endsection
