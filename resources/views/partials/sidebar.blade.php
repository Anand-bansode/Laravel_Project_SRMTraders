<div class="col-md-2 bg-dark text-white min-vh-100 pt-4 position-relative overflow-hidden">
    {{-- Animated Background --}}
    <div class="sidebar-bg"></div>
    
    <div class="position-relative z-3">
        {{-- Logo --}}
        <div class="sidebar-header text-center mb-5 pb-4 position-relative">
            <div class="logo-circle">
                <i class="fas fa-store fa-2x"></i>
            </div>
            <h5 class="mb-0 fw-bold text-white logo-text">ShreeRam Traders</h5>
        </div>

        {{-- Navigation --}}
        <ul class="nav flex-column px-3">
            <li class="nav-item mb-3 sidebar-item">
                <a href="{{ url('/admin/dashboard') }}" class="nav-link sidebar-link">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item mb-3 sidebar-item">
                <a href="{{ url('/admin/orders') }}" class="nav-link sidebar-link">
                    <i class="fas fa-shopping-cart me-2"></i>
                    <span>Orders</span>
                </a>
            </li>

            <li class="nav-item mb-3 sidebar-item">
                <a href="{{ url('/admin/products') }}" class="nav-link sidebar-link">
                    <i class="fas fa-boxes me-2"></i>
                    <span>Products</span>
                </a>
            </li>

            <li class="nav-item mb-3 sidebar-item">
                <a href="{{ url('/admin/customers') }}" class="nav-link sidebar-link">
                    <i class="fas fa-users me-2"></i>
                    <span>Customers</span>
                </a>
            </li>
            <li>
                <a href="/admin/enquiries" class="nav-link sidebar-link">
                    <i class="fas fa-comments me-2"></i>
                    <span>Enquiries</span>
                </a>
            </li>

            {{-- Divider --}}
            <hr class="sidebar-divider my-4 bg-white opacity-25">

            {{-- FIXED LOGOUT - Direct Link --}}
            <li class="nav-item mt-auto sidebar-item">
                <a href="{{ route('logout') }}" 
                   class="nav-link sidebar-link text-danger logout-link"
                   onclick="event.preventDefault(); 
                           document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    <span>Logout</span>
                </a>
                
                {{-- Hidden Form --}}
                <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </div>
</div>

<style>
.sidebar-bg {
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background: linear-gradient(180deg, rgba(13,110,253,0.1) 0%, rgba(102,126,234,0.15) 50%, rgba(25,135,84,0.1) 100%);
    z-index: 1;
}

.sidebar-link {
    color: rgba(255,255,255,0.9) !important;
    padding: 16px 20px !important;
    border-radius: 14px !important;
    font-weight: 500 !important;
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    position: relative !important;
    transition: all 0.4s ease !important;
    background: rgba(255,255,255,0.05) !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
    margin-bottom: 8px !important;
    text-decoration: none !important;
    pointer-events: auto !important;
    z-index: 10 !important;
}

.sidebar-link:hover {
    color: white !important;
    background: linear-gradient(135deg, rgba(255,255,255,0.2), rgba(255,255,255,0.1)) !important;
    transform: translateX(6px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3) !important;
    border-color: rgba(255,255,255,0.3) !important;
}

.logout-link {
    color: #ff6b6b !important;
    border-color: rgba(255,107,107,0.3) !important;
}

.logout-link:hover {
    color: white !important;
    background: linear-gradient(135deg, #ff6b6b, #ff5252) !important;
    transform: translateX(6px) scale(1.02) !important;
}

/* Active State */
.sidebar-link.active, 
.sidebar-link[href="{{ url()->current() }}"] {
    background: linear-gradient(135deg, #667eea, #764ba2) !important;
    color: white !important;
    box-shadow: 0 10px 30px rgba(102,126,234,0.4) !important;
}

.logo-circle {
    width: 70px; height: 70px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 15px;
    box-shadow: 0 10px 30px rgba(102,126,234,0.4);
    animation: pulse 2s infinite;
}

.logo-circle i { color: white; font-size: 1.8rem; }

.sidebar-divider {
    border: none; height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* Mobile */
@media (max-width: 768px) {
    .sidebar-link { padding: 14px 16px !important; font-size: 0.95rem !important; }
}
</style>


<style>
/* Sidebar Enhanced Styling */
.sidebar-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(180deg, 
        rgba(13,110,253,0.1) 0%, 
        rgba(102,126,234,0.15) 50%, 
        rgba(25,135,84,0.1) 100%);
    z-index: 1;
    opacity: 0.3;
}

.sidebar-item {
    position: relative;
    margin-bottom: 12px !important;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.sidebar-link {
    color: rgba(255,255,255,0.85) !important;
    padding: 16px 20px !important;
    border-radius: 14px !important;
    font-weight: 500 !important;
    font-size: 1rem !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    position: relative !important;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
    background: transparent !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
    backdrop-filter: blur(10px);
}

.sidebar-link:hover {
    color: white !important;
    background: linear-gradient(135deg, rgba(255,255,255,0.15), rgba(255,255,255,0.05)) !important;
    transform: translateX(8px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    border-color: rgba(255,255,255,0.3) !important;
}

.sidebar-link i {
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

.sidebar-link:hover i {
    transform: scale(1.1);
}

.link-arrow {
    font-size: 0.8rem;
    opacity: 0;
    transform: translateX(-10px);
    transition: all 0.3s ease;
}

.sidebar-link:hover .link-arrow {
    opacity: 1;
    transform: translateX(0);
}

/* Active State */
.sidebar-link.active {
    color: white !important;
    background: linear-gradient(135deg, #667eea, #764ba2) !important;
    box-shadow: 0 10px 30px rgba(102,126,234,0.4) !important;
    border-color: rgba(255,255,255,0.3) !important;
}

/* Logo Styling */
.logo-circle {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    box-shadow: 0 10px 30px rgba(102,126,234,0.4);
    position: relative;
    animation: logoPulse 2s infinite;
}

.logo-circle i {
    color: white;
}

.logo-glow {
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 90px;
    height: 90px;
    background: radial-gradient(circle, rgba(102,126,234,0.3), transparent);
    border-radius: 50%;
    z-index: -1;
    animation: glow 3s ease-in-out infinite alternate;
}

.logo-text {
    background: linear-gradient(135deg, #fff, rgba(255,255,255,0.9));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-size: 1.3rem !important;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

/* Logout Button */
.logout-link {
    color: #ff6b6b !important;
    border-color: rgba(255,107,107,0.3) !important;
}

.logout-link:hover {
    color: white !important;
    background: linear-gradient(135deg, #ff6b6b, #ff5252) !important;
    transform: translateX(8px) scale(1.02) !important;
    box-shadow: 0 10px 30px rgba(255,107,107,0.4) !important;
}

/* Divider */
.sidebar-divider {
    border: none;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    margin: 30px 0;
}

/* Status Indicator */
.status-indicator {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px 20px;
    background: rgba(255,255,255,0.05);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.1);
}

.status-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

.status-dot.online {
    background: #10b981;
    box-shadow: 0 0 10px rgba(16,185,129,0.6);
}

/* Animations */
@keyframes logoPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

@keyframes glow {
    0% { opacity: 0.5; transform: translateX(-50%) scale(1); }
    100% { opacity: 0.8; transform: translateX(-50%) scale(1.2); }
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(16,185,129,0.7); }
    70% { box-shadow: 0 0 0 10px rgba(16,185,129,0); }
    100% { box-shadow: 0 0 0 0 rgba(16,185,129,0); }
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar-link {
        padding: 14px 16px !important;
        font-size: 0.95rem !important;
    }
    
    .logo-circle {
        width: 60px;
        height: 60px;
    }
    
    .logo-text {
        font-size: 1.1rem !important;
    }
}

/* Scrollbar */
.sidebar-item::-webkit-scrollbar {
    width: 4px;
}

.sidebar-item::-webkit-scrollbar-track {
    background: rgba(255,255,255,0.1);
}

.sidebar-item::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.3);
    border-radius: 2px;
}
</style>

<script>
// Add active class to current page
document.addEventListener('DOMContentLoaded', function() {
    const currentPath = window.location.pathname;
    const sidebarLinks = document.querySelectorAll('.sidebar-link');
    
    sidebarLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href && currentPath.includes(href.split('/').pop())) {
            link.classList.add('active');
        }
    });
    
    // Smooth hover effect
    sidebarLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(8px)';
        });
        
        link.addEventListener('mouseleave', function() {
            if (!this.classList.contains('active')) {
                this.style.transform = 'translateX(0)';
            }
        });
    });
});
</script>
