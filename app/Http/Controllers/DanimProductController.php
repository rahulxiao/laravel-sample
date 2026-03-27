<?php

namespace App\Http\Controllers;

use App\Models\DanimProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DanimProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = DanimProduct::all();
        return response()->json($products);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image' => 'nullable|string',
            'category' => 'nullable|string',
            'subcategory' => 'nullable|string',
            'brand' => 'nullable|string',
            'size' => 'nullable|string',
            'color' => 'nullable|string',
            'material' => 'nullable|string',
            'style' => 'nullable|string',
            'fit' => 'nullable|string',
            'occasion' => 'nullable|string',
            'season' => 'nullable|string',
            'discount' => 'nullable|numeric',
            'stock' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $product = DanimProduct::create($validated);
        
        return response()->json($product, 201);
    }

    public function show(DanimProduct $product): JsonResponse
    {
        return response()->json($product);
    }

    public function update(Request $request, DanimProduct $product): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric',
            'image' => 'nullable|string',
            'category' => 'nullable|string',
            'subcategory' => 'nullable|string',
            'brand' => 'nullable|string',
            'size' => 'nullable|string',
            'color' => 'nullable|string',
            'material' => 'nullable|string',
            'style' => 'nullable|string',
            'fit' => 'nullable|string',
            'occasion' => 'nullable|string',
            'season' => 'nullable|string',
            'discount' => 'nullable|numeric',
            'stock' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $product->update($validated);
        
        return response()->json($product);
    }

    public function destroy(DanimProduct $product): JsonResponse
    {
        $product->delete();
        
        return response()->json(['message' => 'Product deleted successfully']);
    }
}
