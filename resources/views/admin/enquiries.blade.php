@extends('layouts.app')

@section('content')
<div class="container-fluid" style="padding-top: 180px;">
    <div class="row">
        @include('partials.sidebar')

        <main role="main" class="col-md-10 ml-sm-auto px-md-4">
          

            <div class="py-4">
                <h2>All Enquiries</h2>
                <table border="1" cellpadding="10" class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($enquiries as $index => $e)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $e->product }}</td>
                            <td>{{ $e->name }}</td>
                            <td>{{ $e->phone }}</td>
                            <td>{{ $e->message }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
@endsection
<style>
/* Sidebar Styling */
.sidebar {
    height: 100vh;
    padding-top: 200px;
    position: sticky;
    top: 0;
    box-shadow: 2px 0 5px rgba(0,0,0,0.1);
    border-right: 1px solid #dee2e6;
}

.sidebar-sticky {
    padding: 2rem 0;
}

.nav-link {
    color: #495057 !important;
    padding: 1rem 1.5rem;
    font-weight: 500;
    border-radius: 0 15px 15px 0;
    margin: 0.25rem 1rem;
    transition: all 0.3s ease;
    position: relative;
}

.nav-link:hover {
    color: #007bff !important;
    background-color: rgba(0,123,255,0.1);
    transform: translateX(5px);
}

.nav-link.active {
    background-color: #007bff;
    color: white !important;
    box-shadow: 0 4px 12px rgba(0,123,255,0.3);
}

.nav-link.active::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 30px;
    background: #fff;
    border-radius: 0 2px 2px 0;
}

/* Main Content */
main {
    background-color: #f8f9fa;
    min-height: 100vh;
}

.navbar {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.navbar-brand {
    font-size: 1.5rem;
    font-weight: 700;
    color: #007bff !important;
}

/* Table Styling */
.table {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: none;
    margin-top: 1.5rem;
}

.table thead th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.875rem;
    letter-spacing: 0.5px;
    border: none;
    padding: 1.25rem 1rem;
}

.table tbody tr {
    transition: all 0.3s ease;
}

.table tbody tr:hover {
    background-color: #f8f9ff;
    transform: scale(1.01);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.table td {
    padding: 1.25rem 1rem;
    vertical-align: middle;
    border-color: #f1f3f4;
    font-weight: 500;
}

.table tbody tr:nth-child(even) {
    background-color: #fdfdff;
}

/* Buttons */
.btn-outline-secondary {
    border: 2px solid #6c757d;
    padding: 0.5rem 1.5rem;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(108,117,125,0.4);
}

/* Page Header */
h2 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 2rem;
    position: relative;
}

h2::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 60px;
    height: 4px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 2px;
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar {
        position: fixed;
        z-index: 1050;
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .sidebar.show {
        transform: translateX(0);
    }
    
    main {
        margin-left: 0 !important;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
}

/* Container */
.container-fluid {
    padding: 0;
}

.py-4 {
    padding: 2.5rem 0 !important;
}

/* Loading Animation (Optional enhancement) */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.table {
    animation: fadeInUp 0.6s ease-out;
}
</style>
