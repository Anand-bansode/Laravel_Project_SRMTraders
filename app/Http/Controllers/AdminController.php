<?php

namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Enquiry;

class AdminController extends Controller
{
    

public function enquiries()
{
    $enquiries = Enquiry::latest()->get();
    return view('admin.enquiries', compact('enquiries'));
}

public function dashboard()
{
    $totalOrders = Order::count();
    $totalCustomers = User::count();
    $totalProducts = Product::count();

    $totalRevenue = Order::sum('totalAmount');

    $recentOrders = Order::latest()->take(5)->get();

    $lowStockProducts = Product::where('stock','<',10)->get();

    $pendingOrders = Order::where('status','Pending')->count();
    $deliveredOrders = Order::where('status','Delivered')->count();
    $cancelledOrders = Order::where('status','Cancelled')->count();

    $monthlyCounts = [];

    for($i=1;$i<=12;$i++){
        $monthlyCounts[] = Order::whereMonth('created_at',$i)->count();
    }

    return view('admin.dashboard', compact(
        'totalOrders',
        'totalCustomers',
        'totalProducts',
        'totalRevenue',
        'recentOrders',
        'lowStockProducts', 
        'pendingOrders',
        'deliveredOrders',
        'cancelledOrders',
        'monthlyCounts'
    ));
}
public function customers(Request $request)
{

$search = $request->search;

$customers = User::when($search,function($query) use ($search){

$query->where('storeName','like',"%$search%")
      ->orWhere('ownerName','like',"%$search%")
      ->orWhere('email','like',"%$search%")
      ->orWhere('phone','like',"%$search%");

})->latest()->get();

return view('admin.customers',compact('customers'));

}

//for view history


public function customerHistory($id)
{

$customer = User::findOrFail($id);

$orders = Order::where('email',$customer->email)
                ->latest()
                ->get();

$totalOrders = $orders->count();

$totalAmount = $orders->sum('totalAmount');

return view('admin.customer-history',[
    'customer'=>$customer,
    'orders'=>$orders,
    'totalOrders'=>$totalOrders,
    'totalAmount'=>$totalAmount
]);

}
}
