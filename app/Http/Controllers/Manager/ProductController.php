<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\Manager\StoreProductsRequest;
use App\Http\Requests\Manager\UpdateProductsRequest;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::all();

        return view('manager.products.index', compact('products'));
    }

    public function create()
    {
        $products = Product::all();

        return view('manager.products.create', compact('products'));
    }

    public function store(StoreProductsRequest $request)
    {
        $validated = $request->validated();

        Product::create([
            'name'             => $validated['name'],
            'sku'              => $validated['sku'],
            'category'         => $validated['category'],
            'price'            => $validated['price'],
            'quantity'         => 0,
            'tax_percent'      => $validated['tax_percent'],
            'discount_percent' => $validated['discount_percent'],
        ]);

        return redirect()->route('manager.products.index')
            ->with('success', 'Product ' . $validated['name'] . ' created successfully.');
    }

    public function show(string $id)
    {
        $products = Product::find($id);

        return view('manager.products.show', compact('products'));
    }

    public function edit(string $id)
    {
        $products = Product::find($id);

        return view('manager.products.edit', compact('products'));
    }

    public function update(UpdateProductsRequest $request, Product $product)
    {
        $validated = $request->validated();

        $product->update([
            'name'             => $validated['name'],
            'sku'              => $validated['sku'],
            'category'         => $validated['category'],
            'price'            => $validated['price'],
            // 'quantity'         => 0,
            'tax_percent'      => $validated['tax_percent'],
            'discount_percent' => $validated['discount_percent'],
        ]);

        return redirect()->route('manager.products.index')
            ->with('success', 'Product ' . $validated['name'] . ' updated successfully.');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('manager.products.index')
            ->with('success', 'Product "' . $product->name . '" deleted successfully.');
    }
}
