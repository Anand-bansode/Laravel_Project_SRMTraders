@extends('layouts.app')
@section('content')

<div class="orders-wrapper">
    <div class="container" style="padding-top: 150px;">
        <div class="page-header">
            <h1>My Orders</h1>
            <p>Track all your recent purchases</p>
        </div>

        @if($orders->count() == 0)
            <div class="no-orders">
                <div class="no-orders-icon">📦</div>
                <h3>No orders found</h3>
                <p>Your orders will appear here once you make a purchase</p>
                <a href="/order" class="btn btn-primary">Start Shopping</a>
            </div>
        @else
            <div class="orders-list">
                @foreach($orders as $order)
                <div class="order-item">
                    <div class="order-top">
                        <div class="order-info">
                            <div class="order-id">Order #{{ $order->id }}</div>
                            <div class="order-date">{{ $order->created_at->format('M d, Y') }}</div>
                        </div>
                        <div class="order-status">
                            @if($order->status == 'Delivered')
                                <span class="status delivered">✓ Delivered</span>
                            @elseif($order->status == 'Cancelled')
                                <span class="status cancelled">✕ Cancelled</span>
                            @else
                                <span class="status pending">⏱ Pending</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="order-bottom">
                        <div class="order-amount">
                            <span>₹{{ number_format($order->totalAmount, 2) }}</span>
                        </div>
                        <div class="order-actions">
                            @if($order->invoiceGenerated ?? true)
                                <a href="{{ route('user.invoice', $order->id) }}" 
                                   class="btn-invoice" target="_blank">
                                    <i class="fas fa-file-pdf"></i> Invoice
                                </a>
                            @else
                                <span class="invoice-waiting">Invoice Processing...</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif

        <div class="actions-bar">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                ← Back to Dashboard
            </a>
            <a href="/order" class="btn btn-primary">Place New Order</a>
        </div>
    </div>
</div>

<style>
* {
    box-sizing: border-box;
}

.orders-wrapper {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    min-height: 100vh;
    padding: 2rem 0;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    position: relative;
    overflow: hidden;
}

.orders-wrapper::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 500px;
    height: 500px;
    background: rgba(255, 182, 193, 0.2);
    border-radius: 50%;
    animation: float 6s ease-in-out infinite;
}

.orders-wrapper::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -5%;
    width: 400px;
    height: 400px;
    background: rgba(135, 206, 250, 0.2);
    border-radius: 50%;
    animation: float 8s ease-in-out infinite reverse;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(30px); }
}

.container {
    max-width: 900px;
    margin: 0 auto;
    padding: 0 20px;
    position: relative;
    z-index: 1;
}

.page-header {
    text-align: center;
    margin-bottom: 3rem;
    animation: slideDown 0.6s ease;
}

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.page-header h1 {
    font-size: 3rem;
    font-weight: 800;
    background: linear-gradient(135deg, #fff 0%, #ffd700 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0 0 0.5rem 0;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
}

.page-header p {
    color: #ffffff;
    font-size: 1.2rem;
    margin: 0;
    font-weight: 500;
}

.no-orders {
    text-align: center;
    padding: 4rem 2rem;
    background: linear-gradient(135deg, #ffffff 0%, #f0f8ff 100%);
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    max-width: 500px;
    margin: 0 auto;
    border: 3px solid rgba(255, 215, 0, 0.3);
}

.no-orders-icon {
    font-size: 5rem;
    margin-bottom: 1.5rem;
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

.no-orders h3 {
    font-size: 1.8rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 0.5rem;
    font-weight: 700;
}

.no-orders p {
    color: #666;
    margin-bottom: 2rem;
    font-size: 1.05rem;
}

.orders-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    margin-bottom: 3rem;
}

.order-item {
    background: linear-gradient(135deg, #ffffff 0%, #f5f5ff 100%);
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 8px 32px rgba(102, 126, 234, 0.3);
    border-left: 6px solid;
    border-image: linear-gradient(to bottom, #ff6b6b, #ffd93d, #6bcf7f) 1;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.order-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}

.order-item:hover {
    box-shadow: 0 16px 48px rgba(102, 126, 234, 0.4);
    transform: translateY(-4px) scale(1.01);
}

.order-item:hover::before {
    left: 100%;
}

.order-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.order-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.order-id {
    font-size: 1.3rem;
    font-weight: 700;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.order-date {
    font-size: 0.95rem;
    color: #888;
    font-weight: 500;
}

.order-status {
    padding: 0.5rem 1.25rem;
    border-radius: 25px;
    font-size: 0.85rem;
    font-weight: 700;
    color: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.status.delivered { 
    background: linear-gradient(135deg, #10b981, #059669);
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
}

.status.pending { 
    background: linear-gradient(135deg, #f59e0b, #d97706);
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
}

.status.cancelled { 
    background: linear-gradient(135deg, #ef4444, #dc2626);
    box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
}

.order-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 2px solid rgba(102, 126, 234, 0.1);
}

.order-amount {
    font-size: 1.8rem;
    font-weight: 800;
    background: linear-gradient(135deg, #ffd93d, #ff6b6b);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.order-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.btn-invoice {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 0.6rem 1.5rem;
    border-radius: 12px;
    text-decoration: none;
    font-size: 0.95rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.btn-invoice:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
}

.invoice-waiting {
    color: #f59e0b;
    font-size: 0.95rem;
    font-weight: 600;
    padding: 0.5rem 1rem;
    background: rgba(245, 158, 11, 0.1);
    border-radius: 8px;
}

.actions-bar {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    padding: 0.9rem 2.5rem;
    border-radius: 12px;
    font-size: 1.05rem;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 2px solid transparent;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
}

.btn-primary:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.6);
}

.btn-secondary {
    background: linear-gradient(135deg, #ffffff, #f0f8ff);
    color: #667eea;
    border-color: #667eea;
    font-weight: 700;
    box-shadow: 0 4px 15px rgba(255,255,255,0.5);
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #f0f8ff, #e0e7ff);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

@media (max-width: 768px) {
    .page-header h1 {
        font-size: 2rem;
    }
    
    .order-top,
    .order-bottom {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .order-bottom {
        width: 100%;
    }
    
    .actions-bar {
        flex-direction: column;
    }
    
    .btn {
        justify-content: center;
        width: 100%;
        max-width: 300px;
    }
}
</style>
@endsection
