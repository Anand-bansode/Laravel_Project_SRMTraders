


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
        border-radius: 20px;
        padding: 40px;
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
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-back:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(108,117,125,0.3);
        color: white !important;
    }

    /* Form Styling */
    .form-container {
        background: #f8f9fa;
        border-radius: 16px;
        padding: 30px;
        border: 1px solid #e9ecef;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 8px;
        display: block;
        font-size: 0.95rem;
    }

    .form-control {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(13,110,253,0.15);
        outline: none;
        transform: translateY(-1px);
    }

    .form-control.price-input {
        font-family: 'Courier New', monospace;
        font-weight: 600;
        letter-spacing: 1px;
    }

    /* Buttons */
    .form-buttons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 30px;
    }

    .btn-save {
        background: linear-gradient(135deg, var(--success-light), var(--success));
        color: white;
        padding: 16px 40px;
        border-radius: 14px;
        font-size: 1.1rem;
        font-weight: 700;
        border: none;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 8px 25px rgba(17,153,142,0.3);
    }

    .btn-save:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 35px rgba(17,153,142,0.4);
        color: white !important;
    }

    .btn-cancel {
        background: linear-gradient(135deg, #6c757d, #5a6268);
        color: white;
        padding: 16px 32px;
        border-radius: 14px;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-cancel:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(108,117,125,0.3);
        color: white !important;
    }

    /* Product Preview */
    .product-preview {
        background: linear-gradient(135deg, #f8f9fa 0%, white 100%);
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 30px;
        border-left: 5px solid var(--primary);
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .preview-title {
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .preview-price {
        font-size: 1.8rem;
        font-weight: 700;
        color: #16a34a;
        margin: 10px 0;
    }

    .preview-stock {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 10px 0;
    }

    .stock-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .stock-high { background: #d4edda; color: #155724; }
    .stock-low { background: #fff3cd; color: #856404; }
    .stock-out { background: #f8d7da; color: #721c24; }

    /* Responsive */
    @media (max-width: 768px) {
        .main-content { padding: 20px; margin: 10px; }
        .page-header { flex-direction: column; align-items: stretch; }
        .form-buttons { flex-direction: column; }
        .btn-save, .btn-cancel { justify-content: center; }
    }
</style>

<div class="container-fluid" style="padding-top: 170px;">
    <div class="row">
        {{-- Sidebar --}}
     
            @include('partials.sidebar')
    
        {{-- Main Content --}}
        <div class="col-md-10 p-4">
            <div class="main-content">
                <div class="page-header">
                    <h1 class="page-title">
                        <i class="fas fa-edit"></i> Edit Product
                    </h1>
                  
                </div>

                {{-- Product Preview --}}
                <div class="product-preview">
                    <h3 class="preview-title">
                        <i class="fas fa-box"></i> Product Preview
                    </h3>
                    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; align-items: center;">
                        <div style="text-align: center;">
                            <div style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                                <i class="fas fa-image fa-2x" style="color: white;"></i>
                            </div>
                        </div>
                        <div>
                            <h4 style="margin: 0 0 10px 0; color: var(--dark);">{{ $product->name }}</h4>
                            <div class="preview-price">₹{{ number_format($product->price, 2) }}</div>
                            <div class="preview-stock">
                                <i class="fas fa-warehouse"></i>
                                <span class="stock-{{ $product->stock > 10 ? 'high' : ($product->stock > 0 ? 'low' : 'out') }}">
                                    {{ $product->stock }} in Stock
                                </span>
                            </div>
                            <div style="margin-top: 10px;">
                                <span class="badge bg-info">{{ $product->category }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Edit Form --}}
                <form method="POST" action="{{ route('products.update', $product->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-container">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-tag me-2"></i> Product Name
                                    </label>
                                    <input type="text" name="name" 
                                           value="{{ old('name', $product->name) }}" 
                                           class="form-control @error('name') is-invalid @enderror"
                                           placeholder="Enter product name" required>
                                    @error('name')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-rupee-sign me-2"></i> Price (₹)
                                    </label>
                                    <input type="number" name="price" step="0.01" min="0"
                                           value="{{ old('price', $product->price) }}" 
                                           class="form-control price-input @error('price') is-invalid @enderror"
                                           placeholder="0.00" required>
                                    @error('price')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-warehouse me-2"></i> Stock Quantity
                                    </label>
                                    <input type="number" name="stock" min="0"
                                           value="{{ old('stock', $product->stock) }}" 
                                           class="form-control @error('stock') is-invalid @enderror"
                                           placeholder="0" required>
                                    @error('stock')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-layer-group me-2"></i> Category
                                    </label>
                                    <input type="text" name="category" 
                                           value="{{ old('category', $product->category) }}" 
                                           class="form-control @error('category') is-invalid @enderror"
                                           placeholder="e.g. Groceries, Spices" required>
                                    @error('category')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="btn-save">
                            <i class="fas fa-save"></i> Update Product
                        </button>
                       
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
