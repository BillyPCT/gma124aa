<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        return view('dashboard.produk.index', ['products' => Product::latest()->get()]);
    }

    public function create()
    {
        return view('dashboard.produk.form', ['product' => new Product]);
    }

    public function store(Request $request)
    {
        Product::create($this->data($request));

        return redirect()->route('dashboard.produk.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('dashboard.produk.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $oldImage = $product->image;
        $product->update($this->data($request));

        if ($oldImage && $oldImage !== $product->image) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('dashboard.produk.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('dashboard.produk.index')->with('success', 'Produk dihapus.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'price' => 'required|integer|min:0',
            'qty' => 'required|integer|min:0',
            'description' => 'required|string|max:2000',
            'category' => ['required', Rule::in(Product::CATEGORIES)],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        return $data;
    }
}