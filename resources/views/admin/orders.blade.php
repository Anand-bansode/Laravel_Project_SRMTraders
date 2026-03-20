@extends('layouts.app')
@section('content')
<style>
    :root {
        --primary: #0d6efd;
        --success: #198754;
        --warning: #ffc107;
        --danger: #dc3545;
    }

    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        font-family: 'Inter', sans-serif;
    }

    .main-content {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        margin-bottom: 30px;
    }

    h2 {
        color: #212529;
        font-weight: 700;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Table Styling */
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        margin-top: 20px;
    }

    th {
        background: linear-gradient(135deg, var(--primary), #0a58ca);
        color: white;
        padding: 16px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    td {
        padding: 16px;
        border-bottom: 1px solid #e9ecef;
        font-size: 14px;
    }

    tr:hover {
        background: #f8f9fa;
        transform: scale(1.01);
    }

    /* Status Dropdown */
    .status-select {
        border: 2px solid var(--primary);
        border-radius: 12px;
        padding: 8px 12px;
        font-size: 14px;
        background: white;
    }

    /* Buttons */
    .btn-custom {
        padding: 8px 16px;
        border-radius: 12px;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        margin-right: 5px;
        margin-bottom: 5px;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, var(--primary), #0a58ca);
        color: white;
    }

    .btn-info-custom {
        border: 2px solid var(--primary);
        color: var(--primary);
        background: white;
    }

    .btn-info-custom:hover {
        background: var(--primary);
        color: white;
    }

    .btn-danger-custom {
        background: linear-gradient(135deg, var(--danger), #bb2d3b);
        color: white;
        border: none;
    }

    .btn-danger-custom:hover {
        background: linear-gradient(135deg, #c82333, var(--danger));
        color: white;
        transform: translateY(-1px);
    }
</style>

<div class="container-fluid" style="padding-top: 170px;">
    <div class="row">
        {{-- Sidebar --}}
        @include('partials.sidebar')

        {{-- Main Content --}}
        <div class="col-md-10 p-4">
            <div class="main-content">
                @if(session('success'))
                <div class="alert alert-success mb-4">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger mb-4">
                    {{ session('error') }}
                </div>
                @endif

                <h2>
                    <i class="fas fa-boxes"></i> All Orders
                </h2>

                {{-- Orders Table --}}
                <table>
                    <thead>
                        <tr>
                            <th>Sr</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Store</th>
                            <th>Products</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $index => $order)
                            <tr>
                                <td>{{ $index+1 }}</td>
                                <td>{{ $order->name }}</td>
                                <td>{{ $order->phone }}</td>
                                <td>{{ $order->storeName }}</td>
                                <td>
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn-custom btn-info-custom">
                                        <i class="fas fa-eye me-1"></i> View
                                    </a>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('orders.status', $order->id) }}" style="display:inline;">
                                        @csrf
                                        <select name="status" class="status-select" onchange="this.form.submit()">
                                            <option {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                            <option {{ $order->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                                            <option value="Cancelled">Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                               {{-- Action column me ye rakho --}}
<td>
    <div class="d-flex gap-2">
       <a href="{{ route('orders.show', $order->id) }}" class="btn-custom btn-info-custom">
                                        <i class="fas fa-eye me-1"></i> View
                                    </a>
        
        {{-- DELETE BUTTON --}}
        <form method="POST" action="{{ route('admin.orders.destroy', $order->id) }}" 
              style="display:inline;" onsubmit="return confirm('delete Order Permanently?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-custom btn-danger-custom" 
                    onclick="return confirm('Delete Order Permanently?')">
                <i class="fas fa-trash me-1"></i> Delete
            </button>
        </form>
    </div>
</td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No orders found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
