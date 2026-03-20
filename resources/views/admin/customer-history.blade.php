

@extends('layouts.app')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@section('content')
<style>
    :root {
        --primary: #667eea;
        --primary-dark: #764ba2;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --info: #3b82f6;
        --dark: #212529;
    }

    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        font-family: 'Inter', sans-serif;
    }

    .main-content {
        background: white;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        margin-bottom: 30px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .page-title {
        color: var(--dark);
        font-weight: 700;
        font-size: 2rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .btn-back {
        background: linear-gradient(135deg, #6c757d, #5a6268);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-back:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(108,117,125,0.3);
        color: white !important;
    }

    /* Customer Info Card */
    .customer-card {
        background: linear-gradient(135deg, #f8f9fa 0%, white 100%);
        border-radius: 16px;
        padding: 25px;
        border-left: 5px solid var(--primary);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        margin-bottom: 25px;
    }

    .customer-title {
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .customer-info p {
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1rem;
    }

    .customer-info i {
        width: 20px;
        color: var(--primary);
        font-size: 1.1rem;
    }

    /* Stats Card */
    .stats-card {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: 16px;
        padding: 25px;
        color: white;
        box-shadow: 0 10px 30px rgba(102,126,234,0.3);
        margin-bottom: 30px;
    }

    .stats-title {
        font-weight: 600;
        margin-bottom: 20px;
        opacity: 0.95;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .stat-item {
        text-align: center;
        padding: 15px;
        background: rgba(255,255,255,0.15);
        border-radius: 12px;
        backdrop-filter: blur(10px);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    /* Orders Table */
    .orders-table {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin-bottom: 25px;
    }

    .table {
        margin: 0;
    }

    .table thead th {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        padding: 18px 16px;
        border: none;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table td {
        padding: 20px 16px;
        border-bottom: 1px solid #e9ecef;
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background: #f8f9fa;
    }

    .products-list {
        max-height: 100px;
        overflow-y: auto;
    }

    .product-item {
        background: #f8f9fa;
        padding: 8px 12px;
        border-radius: 8px;
        margin-bottom: 5px;
        font-size: 0.9rem;
        border-left: 3px solid var(--success);
    }

    .status-badge {
        padding: 8px 16px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
    }

    .status-pending { background: linear-gradient(135deg, #fbbf24, #f59e0b); color: white; }
    .status-delivered { background: linear-gradient(135deg, #10b981, #059669); color: white; }
    .status-cancelled { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; }

    .no-orders {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .no-orders i {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    @media (max-width: 768px) {
        .main-content { padding: 20px; margin: 10px; }
        .page-header { flex-direction: column; align-items: stretch; }
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="container-fluid" style="padding-top: 170px;">
    <div class="row">
        {{-- Sidebar --}}
        
            @include('partials.sidebar')
  

        <div class="col-md-10 p-4">
            <div class="main-content animate__animated animate__fadeIn">
                <div class="page-header">
                    <h1 class="page-title">
                        <i class="fas fa-history"></i> Order History
                    </h1>
                    <a href="{{ url('/admin/customers') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Back to Customers
                    </a>
                </div>

                {{-- Customer Info --}}
                <div class="customer-card animate__animated animate__fadeInUp">
                    <h3 class="customer-title">
                        <i class="fas fa-user"></i> Customer Details
                    </h3>
                    <div class="customer-info">
                        <p><i class="fas fa-store"></i><strong>Store Name:</strong> {{ $customer->storeName }}</p>
                        <p><i class="fas fa-user-tie"></i><strong>Owner Name:</strong> {{ $customer->ownerName }}</p>
                        <p><i class="fas fa-envelope"></i><strong>Email:</strong> {{ $customer->email }}</p>
                        <p><i class="fas fa-phone"></i><strong>Phone:</strong> {{ $customer->phone }}</p>
                        <p><i class="fas fa-calendar-check"></i><strong>Joined On:</strong> {{ optional($customer->created_at)->format('d M Y') }}</p>
                    </div>
                </div>

                {{-- Stats Card --}}
                <div class="stats-card animate__animated animate__fadeInUp animate__delay-1s">
                    <h3 class="stats-title">
                        <i class="fas fa-chart-bar"></i> Order Statistics
                    </h3>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-number">{{ $totalOrders }}</div>
                            <div>Total Orders</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">₹{{ number_format($totalAmount, 2) }}</div>
                            <div>Total Spent</div>
                        </div>
                    </div>
                </div>

                {{-- Orders Table --}}
                @if($orders->count() > 0)
                    <div class="orders-table animate__animated animate__fadeInUp animate__delay-2s">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Products</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $index => $order)
                                    <tr class="animate__animated animate__fadeInUp" style="animation-delay: {{ ($index * 0.1) + 0.3 }}s">
                                        <td><strong>#{{ $order->id }}</strong></td>
                                        <td>
                                            @php
                                                $names = json_decode($order->productName);
                                                $qty = json_decode($order->productQty);
                                            @endphp
                                            @if($names)
                                                <div class="products-list">
                                                    @foreach($names as $itemIndex => $name)
                                                        <div class="product-item">
                                                            <i class="fas fa-box me-2"></i>
                                                            {{ $name }} 
                                                            @if(isset($qty[$itemIndex]))
                                                                <span class="badge bg-success ms-2">{{ $qty[$itemIndex] }}</span>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted">No products</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong class="text-success">₹{{ number_format($order->totalAmount, 2) }}</strong>
                                        </td>
                                        <td>
                                            <span class="status-badge status-{{ strtolower($order->status ?? 'pending') }}">
                                                {{ $order->status ?? 'Pending' }}
                                            </span>
                                        </td>
                                        <td>
                                            <i class="fas fa-calendar text-muted me-2"></i>
                                            {{ optional($order->created_at)->format('d M Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                  
                @else
                    <div class="no-orders animate__animated animate__fadeInUp animate__delay-2s">
                        <i class="fas fa-receipt-slash fa-3x mb-4"></i>
                        <h4>No orders found</h4>
                        <p class="mb-0">This customer hasn't placed any orders yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
