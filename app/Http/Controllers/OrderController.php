<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    
public function showForm()
{
return view('order');
}

public function store(Request $req)
{
    // validation
    $req->validate([
        'name'=>'required',
        'phone'=>'required',
        'email'=>'required',
        'storeName'=>'required',
        'address'=>'required',
        'productName'=>'required|array',
        'productQty'=>'required|array'
    ]);

    $products = [];

    foreach ($req->productName as $i => $name) {

        if($name){ 

            $products[] = [
                'name' => $name,
                'quantity' => $req->productQty[$i],
                'price' => 0,
                'rowTotal' => 0
            ];
        }
    }

    Order::create([
        'name'=>$req->name,
        'phone'=>$req->phone,
        'email'=>$req->email,
        'storeName'=>$req->storeName,
        'address'=>$req->address,
        'products'=>$products
    ]);

    return back()->with('success','Order placed successfully');
}



public function index()
{
    $orders = Order::latest()->get();

    return view('admin.orders',compact('orders'));
}

public function updateStatus($id)
{
    $order = Order::findOrFail($id);

    if($order->status == "Pending"){
        $order->status = "Delivered";
    }else{
        $order->status = "Pending";
    }

    $order->save();

    return redirect()->back();
}
public function show($id)
{
    $order = Order::findOrFail($id);

    return view('admin.order-details',compact('order'));
}


//Amount update 
public function updateAmounts(Request $request, $id)
{
    $order = Order::findOrFail($id);

    // Validation
    $request->validate([
        'price.*' => 'nullable|numeric|min:0',
        'rowTotal.*' => 'nullable|numeric|min:0',
        'subTotal' => 'required|numeric|min:0',
        'gst' => 'required|numeric|min:0|max:100',
        'deliveryCharges' => 'required|numeric|min:0',
        'discount' => 'required|numeric|min:0',
        'totalAmount' => 'required|numeric|min:0'
    ]);

    
    $products = $order->products ?? [];

    // Update products prices & rowTotals
    if($request->has('price') && $request->has('rowTotal')) {
        foreach($request->price as $index => $price) {
            if(isset($products[$index])) {
                $products[$index]['price'] = (float) $price;
                $products[$index]['rowTotal'] = (float) $request->rowTotal[$index];
            }
        }
    }

    // Update order data
    $order->update([
        'products' => $products,
        'subTotal' => (float) $request->subTotal,
        'gst' => (float) $request->gst,
        'deliveryCharges' => (float) $request->deliveryCharges,
        'discount' => (float) $request->discount,
        'totalAmount' => (float) $request->totalAmount
    ]);

    return back()->with('success', '✅ Amounts updated successfully! Total: ₹' . number_format($request->totalAmount, 2));
}

// OrderController.php
public function destroy(Order $order)
{
    try {
        $order->delete();
        return redirect()->route('admin.orders')->with('success', 'Order deleted successfully!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error deleting order!');
    }
}

// Invoice generation
// OrderController.php

public function invoice(Order $order)
{
    $products = is_array($order->products) ? $order->products : json_decode($order->products, true) ?? [];
    
    $data = [
        'order' => $order,
        'products' => $products,
        'subTotal' => $order->subTotal ?? 0,
        'gst' => $order->gst ?? 0,
        'deliveryCharges' => $order->deliveryCharges ?? 0,
        'discount' => $order->discount ?? 0,
        'totalAmount' => $order->totalAmount ?? 0
    ];
    

    $pdf = Pdf::loadView('admin.orders.invoice_pdf', $data)
              ->setPaper('a4', 'portrait')
              ->setOptions([
                  'isHtml5ParserEnabled' => true,
                  'isRemoteEnabled' => true,
                  'defaultFont' => 'DejaVuSans',
              ]);
    
    return $pdf->stream('invoice-' . $order->id . '.pdf');
}






}
