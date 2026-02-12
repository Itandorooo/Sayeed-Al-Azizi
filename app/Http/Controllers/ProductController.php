<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    public function index(): \Illuminate\Contracts\View\View
    {
        $products = Product::all();

        if (function_exists('confirmDelete')) {
            confirmDelete('Hapus Data', 'Apakah anda yakin menghapus data ini?');
        }

        return view('product.index', compact('products'));
    }

    public function store(ProductRequest $request): \Illuminate\Http\RedirectResponse
    {
        $productId = $request->input('id');

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if (!$productId) {
            $data['sku'] = Product::nomorSku();
        }

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('products', 'public');
            $data['photo_path'] = $path;
        }

        Product::updateOrCreate(['id' => $productId], $data);

        if (function_exists('toast')) {
            toast('Data berhasil disimpan', 'success');
        } else {
            Alert::success('Berhasil', 'Data disimpan');
        }

        return redirect()->route('master-data.product.index');
    }

    public function destroy($id): \Illuminate\Http\RedirectResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();

        if (function_exists('toast')) {
            toast('Data berhasil dihapus', 'success');
        }

        return redirect()->route('master-data.product.index');
    }

    public function getData(): \Illuminate\Http\JsonResponse
    {
        $search = request()->query('search');
        $product = Product::where('nama_product', 'like', "%$search%")->get();
        return response()->json($product);
    }

    public function cekStok(): \Illuminate\Http\JsonResponse
    {
        $product = Product::find(request()->query('id'));
        return response()->json($product ? $product->stok : 0);
    }

    public function cekHarga(): \Illuminate\Http\JsonResponse
    {
        $product = Product::find(request()->query('id'));
        return response()->json($product ? $product->harga_jual : 0);
    }
}
