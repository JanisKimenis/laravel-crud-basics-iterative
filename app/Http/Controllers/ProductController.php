<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index() {
        $products = Product::all();
        return view('products.index', ['allProducts' => $products]);
    }

    public function create() {
        return view('products.create');
    }

    public function store(Request $request) {
        try {
            $data = $request->validate([
                'name' => 'required|max:255',
                'quantity' => 'required|integer',
                'description' => 'required',
        ]);

        $product = Product::create($data);

        return redirect()->route('products.show', [$product])->with('success', 'Produkts veiksmīgi izveidots!');


        }catch (ValidationException $e){
            return redirect()->back()->withErrors($e->errors())->withInput();
        }    
    }

    public function show(Product $product) {
        return view('products.show', compact('product'));
    }

    public function destroy(Product $product) {
        $product->delete();
        return redirect()->route('products');
    }

    public function edit(Product $product) {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product) {
        $data = $request->validate([
                'name' => 'required|max:255',
                'quantity' => 'required|integer',
                'description' => 'required',
        ]);

    $product->update($data);
    return redirect()->route('products.show', $product)->with('success', 'Product updated successfully!');
    }
}