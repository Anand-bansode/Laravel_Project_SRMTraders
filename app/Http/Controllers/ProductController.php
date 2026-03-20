<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */


public function index()
{
    $products = Product::oldest()->get();
    return view('admin.products.index', compact('products'));
}

public function create()
{
    return view('admin.products.create');
}

public function store(Request $req)
{
    Product::create([
        'name'=>$req->name,
        'price'=>$req->price,
        'stock'=>$req->stock,
        'category'=>$req->category
    ]);

    return redirect('/admin/products');
}


public function edit($id)
{
    $product = Product::findOrFail($id);
    return view('admin.products.edit',compact('product'));
}

public function update(Request $req,$id)
{
    $product = Product::findOrFail($id);

    $product->update([
        'name'=>$req->name,
        'price'=>$req->price,
        'stock'=>$req->stock,
        'category'=>$req->category
    ]);

    return redirect('/admin/products');
}

public function destroy($id)
{
    $product = Product::findOrFail($id);
    $product->delete();

    return back();
}
}
