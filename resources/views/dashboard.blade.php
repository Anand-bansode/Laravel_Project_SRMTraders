@extends('layouts.app')
@section('content')
<div class="user-dashboard-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 user-content">
                {{-- Welcome Box --}}
                <div class="welcome-box">
                    <h2>
                        <i class="fas fa-hand-wave fa-bounce" style="font-size: 3rem;"></i>
                        👋 Welcome, {{ Auth::user()->ownerName ?? 'User' }}
                    </h2>
                    <p class="store-badge">
                        🏪 {{ Auth::user()->storeName ?? 'My Store' }}
                    </p>
                </div>

                {{-- Dashboard Cards --}}
                <div class="dashboard-container">
                    <div class="dashboard-grid">
                        {{-- My Orders --}}
                        <div class="card orders-card">
                            <div class="card-icon">
                                <i class="fas fa-shopping-cart fa-2x"></i>
                            </div>
                            <h3>📦 My Orders</h3>
                            <p>View your orders & invoices</p>
                            <a href="{{ route('user.orders') }}" class="card-btn orders">
                                <i class="fas fa-list me-2"></i>View Orders
                            </a>
                        </div>

                        {{-- My Profile --}}
                        <div class="card profile-card">
                            <div class="card-icon">
                                <i class="fas fa-user-circle fa-2x"></i>
                            </div>
                            <h3>👤 My Profile</h3>
                            <p>View your account details</p>
                            <a href="{{ route('user.profile') }}" class="card-btn profile">
                                <i class="fas fa-user me-2"></i>Profile
                            </a>
                        </div>

                        {{-- Logout --}}
                        <div class="card logout-card">
                            <div class="card-icon">
                                <i class="fas fa-sign-out-alt fa-2x"></i>
                            </div>
                            <h3>🚪 Logout</h3>
                            <p>Securely logout</p>
                            <a href="{{ route('logout') }}" class="card-btn logout"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-power-off me-2"></i>Logout
                            </a>
                            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.welcome-box {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px;
    border-radius: 15px;
    padding-top: 200px;
    text-align: center;
    margin-bottom: 30px;
    animation: slideInDown 0.8s ease-out;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
}

.welcome-box h2 {
    color: white;
    font-size: 32px;
    margin: 0 0 15px 0;
    animation: fadeInScale 1s ease-out;
}

.store-badge {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 12px 25px;
    border-radius: 25px;
    display: inline-block;
    font-size: 16px;
    margin: 0;
    animation: fadeInUp 1.2s ease-out;
    backdrop-filter: blur(10px);
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    margin-top: 30px;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    text-align: center;
    transition: all 0.3s ease;
    border-top: 5px solid #667eea;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
}

.card-icon {
    font-size: 2rem;
    margin-bottom: 15px;
    color: #667eea;
}

.card h3 {
    font-size: 1.3rem;
    margin: 15px 0;
    color: #333;
}

.card p {
    color: #666;
    font-size: 0.95rem;
    margin-bottom: 20px;
}

.card-btn {
    display: inline-block;
    padding: 10px 20px;
    border-radius: 25px;
    text-decoration: none;
    color: white;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.card-btn.orders { background: linear-gradient(135deg, #3498db, #2980b9); }
.card-btn.profile { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
.card-btn.logout { background: linear-gradient(135deg, #e74c3c, #c0392b); }

.card-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
}

@keyframes slideInDown {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInScale {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 750px) {
    .welcome-box {
        padding: 30px;
    }
    
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
