

@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary: #0d6efd;
        --success: #198754;
        --success-light: #11998e;
        --danger: #dc3545;
        --warning: #ffc107;
        --dark: #212529;
        --light: #f8f9fa;
    }

    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        font-family: 'Inter', sans-serif;
    }

    .main-content {
        background: white;
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 25px 70px rgba(0,0,0,0.15);
        margin-bottom: 40px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.2);
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 35px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .page-title {
        color: var(--dark);
        font-weight: 800;
        font-size: 2.2rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .page-title i {
        background: linear-gradient(135deg, var(--primary), var(--success));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-size: 2.5rem;
    }

    .btn-back {
        background: linear-gradient(135deg, #6c757d, #5a6268);
        color: white;
        padding: 14px 28px;
        border-radius: 16px;
        font-weight: 600;
        font-size: 1rem;
        border: none;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        box-shadow: 0 5px 15px rgba(108,117,125,0.3);
    }

    .btn-back:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(108,117,125,0.4);
        color: white !important;
    }

    /* Form Container */
    .form-container {
        background: linear-gradient(135deg, #f8f9fa 0%, white 100%);
        border-radius: 20px;
        padding: 35px;
        border: 1px solid #e9ecef;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        margin-bottom: 30px;
    }

    .form-section-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 25px;
        padding-bottom: 12px;
        border-bottom: 3px solid var(--primary);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .form-group {
        margin-bottom: 28px;
        position: relative;
    }

    .form-label {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
    }

    .form-control {
        width: 100%;
        padding: 16px 20px;
        border: 2px solid #e9ecef;
        border-radius: 16px;
        font-size: 1rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        height: 56px;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(13,110,253,0.15), 0 8px 25px rgba(13,110,253,0.1);
        transform: translateY(-2px);
        outline: none;
    }

    .form-control::placeholder {
        color: #adb5bd;
        font-weight: 500;
    }

    .price-input {
        font-family: 'SF Mono', 'Roboto Mono', monospace;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* Buttons */
    .form-actions {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 2px dashed #e9ecef;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--success-light));
        color: white;
        padding: 18px 45px;
        border-radius: 18px;
        font-size: 1.1rem;
        font-weight: 700;
        border: none;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: inline-flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 30px rgba(13,110,253,0.3);
        position: relative;
        overflow: hidden;
    }

    .btn-primary:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(13,110,253,0.4);
        color: white !important;
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.6s;
    }

    .btn-primary:hover::before {
        left: 100%;
    }

    .btn-secondary {
        background: linear-gradient(135deg, #6c757d, #5a6268);
        color: white;
        padding: 18px 35px;
        border-radius: 18px;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        box-shadow: 0 5px 15px rgba(108,117,125,0.3);
    }

    .btn-secondary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(108,117,125,0.4);
        color: white !important;
    }

    /* Error Styling */
    .error-message {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #991b1b;
        padding: 12px 20px;
        border-radius: 12px;
        border-left: 4px solid var(--danger);
        margin-bottom: 25px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .success-message {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        padding: 12px 20px;
        border-radius: 12px;
        border-left: 4px solid var(--success);
        margin-bottom: 25px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .main-content {
            padding: 25px 20px;
            margin: 10px;
        }
        
        .page-header {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }
        
        .page-title {
            font-size: 1.8rem;
            justify-content: center;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-primary, .btn-secondary {
            justify-content: center;
        }
    }
</style>

<div class="container-fluid" style="padding-top: 170px;">
    <div class="row">
        {{-- Sidebar --}}
       
            @include('partials.sidebar')
        

        {{-- Main Content --}}
        <div class="col-md-10 p-4">
            <div class="main-content animate__animated animate__fadeIn">
                {{-- Messages --}}
                @if ($errors->any())
                    <div class="error-message animate__animated animate__shakeX">
                        <i class="fas fa-exclamation-triangle fa-lg"></i>
                        <div>
                            <strong>Please fix the following errors:</strong>
                            <ul class="mb-0 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @if(session('success'))
                    <div class="success-message animate__animated animate__bounceIn">
                        <i class="fas fa-check-circle fa-lg"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="page-header">
                    <h1 class="page-title">
                        <i class="fas fa-plus-circle"></i>
                        Add New Product
                    </h1>
                  
                </div>

                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-container animate__animated animate__fadeInUp animate__delay-1s">
                        <h3 class="form-section-title">
                            <i class="fas fa-box-open"></i>
                            Product Details
                        </h3>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-tag"></i>
                                        Product Name
                                    </label>
                                    <input type="text" 
                                           name="name" 
                                           value="{{ old('name') }}"
                                           placeholder="Enter product name (e.g. Basmati Rice)" 
                                           class="form-control @error('name') is-invalid @enderror"
                                           required>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-rupee-sign"></i>
                                        Price (₹)
                                    </label>
                                    <input type="number" 
                                           name="price" 
                                           value="{{ old('price') }}"
                                           step="0.01" min="0" 
                                           placeholder="99.99" 
                                           class="form-control price-input @error('price') is-invalid @enderror"
                                           required>
                                    @error('price')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-warehouse"></i>
                                        Stock Quantity
                                    </label>
                                    <input type="number" 
                                           name="stock" 
                                           value="{{ old('stock') }}"
                                           min="0" 
                                           placeholder="Enter stock (e.g. 100)" 
                                           class="form-control @error('stock') is-invalid @enderror"
                                           required>
                                    @error('stock')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-layer-group"></i>
                                        Category
                                    </label>
                                    <input type="text" 
                                           name="category" 
                                           value="{{ old('category') }}"
                                           placeholder="e.g. Groceries, Spices, Grains" 
                                           class="form-control @error('category') is-invalid @enderror"
                                           required>
                                    @error('category')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Image Upload (Optional) --}}
                         
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary animate__animated animate__pulse animate__infinite">
                            <i class="fas fa-plus"></i>
                            Add Product
                        </button>
                    
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
