<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
 use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;


class DashboardController extends Controller
{
   
public function index()
{
    $totalOrders = Order::count();

    $pendingOrders = Order::where('status','Pending')->count();

    $deliveredOrders = Order::where('status','Delivered')->count();

    $totalProducts = Product::count();

    $totalCustomers = User::count();

    $totalRevenue = Order::sum('total_price');

    $recentOrders = Order::latest()->limit(5)->get();

    $lowStockProducts = Product::where('stock','<',5)->get();

    $monthlyCounts = [];

    for($i=1;$i<=12;$i++){
        $monthlyCounts[] = Order::whereMonth('created_at',$i)->count();
    }

    return view('admin.dashboard',compact(
        'totalOrders',
        'pendingOrders',
        'deliveredOrders',
        'totalProducts',
        'totalCustomers',
        'totalRevenue',
        'recentOrders',
        'lowStockProducts',
        'monthlyCounts'
    ));
}
}
