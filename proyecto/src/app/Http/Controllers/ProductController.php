<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $productos = Product::orderBy('name')->get();
        return view('products.index', compact('productos'));
    }
    public function create()
    {
        Product::create(['name' => 'Teclado', 'price' => 19.99, 'stock' => 10]);
        Product::create(['name' => 'Ratón',   'price' => 9.50,  'stock' => 0]);
        return redirect()->route('products.index');
    }
}
