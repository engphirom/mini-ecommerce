<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function products(Request $request)
    {
        $products = DB::table('products')
            ->when($request->name, fn($q, $name) => $q->where('name', 'like', "%{$name}%"))
            ->orderByDesc('product_id')
            ->get();

        return view('admin.product', [
            'module'   => 'product',
            'products' => $products,
        ]);
    }

    public function create()
    {
        return view('admin.product-add');
    }

    public function edit($id)
    {
        $product = DB::table('products')->where('product_id', $id)->first();

        abort_if(!$product, 404);

        return view('admin.product-edit', ['product' => $product]);
    }

    public function getAllProducts()
    {
        $data = DB::table('products')
            ->where('status', 'ACTIVE')
            ->orderByDesc('product_id')
            ->get();

        return response()->json($data, 200);
    }

    public function show($id)
    {
        $product = DB::table('products')
            ->where('product_id', $id)
            ->where('status', 'ACTIVE')
            ->first();

        if (!$product) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        return response()->json($product, 200);
    }

    public function deleteProduct(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $product = DB::table('products')->where('product_id', $request->id)->first();

        if (!$product) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Product not found.'], 404)
                : redirect()->route('admin.product')->with('error', 'Product not found.');
        }

        DB::table('products')->where('product_id', $product->product_id)->delete();

        if ($product->image_url) {
            Storage::disk('public')->delete(Str::after($product->image_url, '/storage/'));
        }

        return $request->expectsJson()
            ? response()->json(['deleted' => true], 200)
            : redirect()->route('admin.product')->with('success', 'Product deleted successfully.');
    }

    public function addProduct(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'      => ['nullable', Rule::in(['ACTIVE', 'INACTIVE'])],
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $imageUrl = '/storage/' . $path;
        }

        $id = DB::table('products')->insertGetId([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price'       => $validated['price'],
            'stock'       => $validated['stock'],
            'image_url'   => $imageUrl,
            'status'      => $validated['status'] ?? 'ACTIVE',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        if ($request->expectsJson()) {
            $product = DB::table('products')->where('product_id', $id)->first();
            return response()->json($product, 201);
        }

        return redirect()->route('admin.product')->with('success', 'Product added successfully.');
    }

    public function editProduct(Request $request)
    {
        $validated = $request->validate([
            'id'          => 'required|integer|exists:products,product_id',
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'      => ['required', Rule::in(['ACTIVE', 'INACTIVE'])],
        ]);

        $product = DB::table('products')->where('product_id', $validated['id'])->first();

        $data = [
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price'       => $validated['price'],
            'stock'       => $validated['stock'],
            'status'      => $validated['status'],
            'updated_at'  => now(),
        ];

        // Replace the image only if a new one was uploaded
        if ($request->hasFile('image')) {
            if ($product->image_url) {
                Storage::disk('public')->delete(Str::after($product->image_url, '/storage/'));
            }
            $path = $request->file('image')->store('products', 'public');
            $data['image_url'] = '/storage/' . $path;
        }

        DB::table('products')->where('product_id', $validated['id'])->update($data);

        if ($request->expectsJson()) {
            $updated = DB::table('products')->where('product_id', $validated['id'])->first();
            return response()->json($updated, 200);
        }

        return redirect()->route('admin.product')->with('success', 'Product updated successfully.');
    }
}
