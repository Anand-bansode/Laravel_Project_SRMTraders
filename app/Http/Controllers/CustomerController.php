<?php

namespace App\Http\Controllers;
use App\Models\User;  
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;

    $customers = User::when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
            $q->where('ownerName', 'like', "%{$search}%")
              ->orWhere('storeName', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    })
    ->where('role', 'user')
    ->latest()
    ->paginate(10)
    ->appends(['search' => $search]);

    return view('admin.customers', compact('customers'));
}

    public function delete(User $customer)
    {
        try {
            $customer->delete();
            return redirect()->route('customers.index')
                ->with('success', $customer->name . ' successfully deleted!');  // storeName नको, name use कर
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error deleting customer!');
        }
    }
}
