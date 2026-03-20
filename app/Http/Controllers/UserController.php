<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Order; 
use App\Models\Enquiry;

class UserController extends Controller
{

public function showRegister()
{
    return view('register');
}

public function register(Request $req)
{
$data = $req->validate([
    'storeName'=>'required',
    'ownerName'=>'required',
    'email'=>'required|email',
    'phone'=>'required',
    'password'=>'required'
]);

$data['password'] = Hash::make($data['password']);

User::create($data);

return redirect('/login');
}


// login page
public function showLogin()
{
    return view('login');
}


// login logic
public function login(Request $req)
{
    // ✅ Validation
    $req->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if(Auth::attempt([
        'email' => $req->email,
        'password' => $req->password
    ])){

        $user = Auth::user();

        if($user->role == 'admin'){
            return redirect('/admin/dashboard');
        }

        return redirect('/dashboard');
    }

    return back()
        ->withInput() // email retain करतो
        ->with('error', 'Invalid email or password!');
}


// logout
public function logout()
{
    Auth::logout();
    return redirect('/login');
}


// user dashboard
public function dashboard()
{
    return view('dashboard');
}

public function viewOrders()
{
  
    $orders = Order::latest()->get();
    return view('user.orders', compact('orders'));
}

public function showProfile()
{
    // Total orders 
    $totalOrders = Order::count();
    return view('user.profile', compact('totalOrders'));
}

public function viewInvoice($id)
{
    $order = Order::findOrFail($id);
    
    $products = $order->products ?? [['name' => 'Items', 'quantity' => 1, 'price' => $order->totalAmount, 'rowTotal' => $order->totalAmount]];
    
    $subTotal = $order->subTotal ?? $order->totalAmount ?? 0;
    $gst = 18; 
    $deliveryCharges = $order->deliveryCharges ?? 0;
    $discount = $order->discount ?? 0;
    $totalAmount = $order->totalAmount ?? 0;
    
    return view('user.invoice', compact('order', 'products', 'subTotal', 'gst', 'deliveryCharges', 'discount', 'totalAmount'));
}


public function saveEnquiry(Request $req)
{
    $req->validate([
        'product' => 'required',
        'name' => 'required',
        'phone' => 'required',
        'message' => 'required'
    ]);

    Enquiry::create([
        'product' => $req->product,
        'name' => $req->name,
        'email' => $req->email,
        'phone' => $req->phone,
        'message' => $req->message,
    ]);

    return back()->with('success', 'Enquiry submitted successfully!');
}



}