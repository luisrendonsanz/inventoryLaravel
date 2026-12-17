<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShowProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function showProduct(ShowProductRequest $request)
    {
        $sortBy = $request->query('sort_by', 'id');
        $sortDirection = $request->query('sort_direction', 'asc');
        $per_page = $request->query("per_page", 10); // si no viene el perpage en la url se le asigna un 10 como predeterminado
        $products = Product::query();
        $products->when($request->has('name'), function ($query) use ($request) { // primer parametro es una la condcion, la segunfa es funcion anonima
            $query->where('name', $request->query('name'));
        });
        $products->when($request->has('stock'), function ($query) use ($request) {
            $query->where('stock', $request->query('stock'));
        });
        $products->orderBy($sortBy, $sortDirection);
        return $products->paginate($per_page); // si trae filtros ejecuta la petcion con los filtros si no tiene filtros ejecuta un select *
    }
    public function deleteProduct(int $id)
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

    public function updateProduct(int $id, StoreProductRequest $request)
    {
        $producto = Product::query()->findOrFail($id);
        $data = $request->validated();
        $producto->update($data);
        return response()->json($producto, 200);
    }

    public function updatePatchProduct(int $id, UpdateProductRequest $request)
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
