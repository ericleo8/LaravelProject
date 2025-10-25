<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    // public function index(Request $request)
    // {
    //     //
    //     // $products = Product::all();
    //     // return response()->json(['products' => $products]);
    //     // $products = Product::all();
    //     // return response()->json($products);

    //     // Ambil keyword dari query param (?keyword=...)
    //     $keyword = $request->input('keyword');

    //     // Kalau ada keyword = filter, kalau tidak = ambil semua
    //     $products = Product::when($keyword, function ($query, $keyword) {
    //         return $query->where('name', 'like', "%{$keyword}%")
    //             ->orWhere('price', 'like', "%{$keyword}%");
    //     })->paginate(5);

    //     // Kembalikan response JSON (untuk API/Postman)
    //     return response()->json($products);
    // }

    //tambahan latihan
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $categoryId = $request->input('category_id');
        $sort = $request->input('sort', 'name'); // default sort by name
        $order = $request->input('order', 'asc'); // default ascending

        $products = Product::with(['category', 'brand'])
            ->when($keyword, function ($q, $keyword) {
                return $q->where('name', 'like', "%{$keyword}%");
            })
            ->when($categoryId, function ($q, $categoryId) {
                return $q->where('category_id', $categoryId);
            })
            ->orderBy($sort, $order)
            ->paginate(5);

        return response()->json($products);
    }


    // public function webIndex(Request $request)
    // {
    //     $keyword = $request->input('keyword');

    //     $products = Product::when($keyword, function ($query, $keyword) {
    //         return $query->where('name', 'like', "%{$keyword}%")
    //             ->orWhere('description', 'like', "%{$keyword}%");
    //     })->paginate(5);

    //     return view('products.index', compact('products', 'keyword'));
    // }

    //tambahan latihan
    public function webIndex(Request $request)
    {
        $keyword = $request->input('keyword');
        $categoryId = $request->input('category_id');
        $sort = $request->input('sort', 'name');
        $order = $request->input('order', 'asc');

        $categories = \App\Models\Category::all();

        $products = \App\Models\Product::with(['category', 'brand'])
            ->when($keyword, fn($q) => $q->where('name', 'like', "%{$keyword}%"))
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->orderBy($sort, $order)
            ->paginate(5);

        return view('products.index', compact('products', 'keyword', 'categories', 'categoryId', 'sort', 'order'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Product::create($request->all());
        return response()->json(['message' => 'Produk berhasil disimpan'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        // $product = Product::find($id);
        // if ($product) {
        //     return response()->json(['product' => $product]);
        // } else {
        //     return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        // }
        $product = Product::findOrFail($id);
        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $validatedData = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.integer' => 'Stok harus berupa bilangan bulat.',
        ]);
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }
        $product->update($validatedData);
        return response()->json(['message' => 'Produk berhasil diupdate', 'product' =>
        $product]);
        // $product = Product::findOrFail($id);
        // $product->update($request->all());
        // return response()->json(['message' => 'Produk berhasil diupdate'], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        // $product = Product::find($id);

        // if (!$product) {
        //     return response()->json(
        //         ['message' => 'Produk tidak ditemukan'],
        //         404
        //     );
        // }
        // $product->delete();
        // return response()->json(['message' => 'Produk berhasil dihapus']);
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Produk berhasil dihapus'], 200);
    }
    public function create()
    {
        // return view('products.create'); // kalau ada blade template
        return response()->json(['message' => 'Halaman form create produk']);
    }

    public function edit($id)
    {
        // $product = Product::findOrFail($id);
        // return view('products.edit', compact('product')); // kalau ada blade template
        return response()->json(['message' => "Halaman form edit produk ID $id"]);
    }
}
