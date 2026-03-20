

@extends('layouts.app')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@section('content')
<style>
    :root {
        --primary: #667eea;
        --primary-dark: #0a58ca;
        --success: #10b981;
        --danger: #ef4444;
        --warning: #f59e0b;
        --info: #3b82f6;
        --dark: #212529;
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
    }

    .header-actions {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    h2 {
        color: var(--dark);
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .search-form {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 15px;
        border: 1px solid #e9ecef;
    }

    .search-form .form-control {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 12px 16px;
        font-size: 1rem;
    }

    .search-form .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
    }

    .btn {
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
        color: white !important;
    }

    .btn-info {
        background: linear-gradient(135deg, var(--info), #2563eb);
        color: white;
    }

    .btn-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
        color: white !important;
    }

    .btn-danger {
        background: linear-gradient(135deg, var(--danger), #dc2626);
        color: white;
    }

    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
        color: white !important;
    }

    .btn-sm {
        padding: 8px 16px;
        font-size: 0.9rem;
    }

    /* Table Styling */
    .table-container {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .table {
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table thead th {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        padding: 18px 16px;
        border: none;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 14px;
    }

    .table td {
        padding: 20px 16px;
        border-bottom: 1px solid #e9ecef;
        vertical-align: middle;
        font-size: 14px;
    }

    .table tbody tr {
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background: #f8f9fa;
        transform: scale(1.01);
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .no-data {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .no-data i {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .header-actions {
            flex-direction: column;
            align-items: stretch;
        }
        
        .search-form {
            margin-bottom: 20px;
        }
        
        .search-form form {
            flex-direction: column;
        }
        
        .table-container {
            overflow-x: auto;
        }
    }
</style>

<div class="container-fluid" style="padding-top: 170px;">
    <div class="row">
        {{-- SIDEBAR --}}
      
            @include('partials.sidebar')
      

        <div class="col-md-10 p-4">
            <div class="main-content animate__animated animate__fadeIn">
                <div class="header-actions animate__animated animate__fadeInUp">
                    <h2>
                        <i class="fas fa-users me-2"></i>
                        All Registered Users
                    </h2>
                </div>

                {{-- Search Form --}}
                <div class="search-form animate__animated animate__fadeInUp animate__delay-1s">
                    <form method="GET" action="{{ url('/admin/customers') }}" class="d-flex">
                        <input
                            type="text"
                            name="search"
                            class="form-control me-2 @error('search') is-invalid @enderror"
                            placeholder="Search by store, owner, email, phone..."
                            value="{{ request('search') }}">
                        @error('search')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                        @if(request('search'))
                            <a href="{{ route('customers.index') }}" class="btn btn-secondary ms-2">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        @endif
                    </form>
                </div>

                {{-- Customers Table --}}
                <div class="table-container animate__animated animate__fadeIn animate__delay-2s">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Store Name</th>
                                <th>Owner Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Joined On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $index => $c)
                                <tr class="animate__animated animate__fadeInUp" 
                                    style="animation-delay: {{ ($index * 0.1) + 0.3 }}s">
                                    <td>
                                        <strong>{{ $c->storeName }}</strong>
                                    </td>
                                    <td>
                                        {{ $c->ownerName }}
                                    </td>
                                    <td>
                                        {{ $c->email }}
                                    </td>
                                    <td>
                                        {{ $c->phone }}
                                    </td>
                                    <td>
                                        {{ optional($c->created_at)->format('d M Y') }}
                                    </td>
                                  <td style="white-space: nowrap;">
    <a href="{{ route('customers.history', $c->id) }}" 
       class="btn btn-info btn-sm me-2">
        <i class="fas fa-history me-1"></i> View History
    </a>
    
  
    <form method="POST" action="{{ route('admin.customers.delete', $c->id) }}" 
          style="display: inline;" 
          onsubmit="return confirm('Are you sure you want to delete {{ $c->storeName }}?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">
            <i class="fas fa-trash me-1"></i> Delete
        </button>
    </form>
</td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="no-data">
                                        <i class="fas fa-user-slash fa-3x mb-3"></i>
                                        <h4>No registered users found</h4>
                                        <p class="mb-0">Try adjusting your search or check back later.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
            
            </div>
        </div>
    </div>
</div>
@endsection
