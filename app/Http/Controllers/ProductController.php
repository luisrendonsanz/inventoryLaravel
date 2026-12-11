<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //


    //usando if sin when
    public function showProduct(Request $request)
    {
        $products = Product::query();
        if ($request->has('name')) {
            $products->where('name', $request->query('name'));
        }
        if ($request->has('stock')) {
            $products->where('stock', $request->query('stock'));
        }
        return $products->get(['*']);
    }
    public function deleteProduct($id)
    {
        $producto = Product::query()->findOrFail($id);
        $producto->delete();
        return response()->noContent();
    }
    public function storeProduct(StoreProductRequest $request)
    {
        $validacion = $request->validated();
        $producto = Product::query()->create($validacion);
        return response()->json($producto, 201);
    }

    public function updateProduct($id, StoreProductRequest $request)
    {
        $producto = Product::query()->findOrFail($id);
        $data = $request->validated();
        $producto->update($data);
        return response()->json($producto, 200);
    }

    public function updatePatchProduct($id, UpdateProductRequest $request)
    {
        $producto = Product::query()->findOrFail($id);
        $data = $request->validated();
        $producto->update($data);
        return response()->json($producto, 200);
    }
    public function getFirst()
    {
        return Product::query()->first(['*']);
    }
}
