<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Pricing;
use App\Support\Rupiah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PriceEstimateController extends Controller
{
    public function __invoke(Request $request, Pricing $pricing): JsonResponse
    {
        $request->validate([
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('is_active', true)],
            'quantity' => ['required', 'string', 'max:10'],
        ]);

        $product = Product::findOrFail($request->integer('product_id'));
        $quantity = Pricing::normalize($request->input('quantity'));

        if ($error = $pricing->quantityError($product, $quantity)) {
            throw ValidationException::withMessages(['quantity' => $error]);
        }

        $total = $pricing->subtotal($product, $quantity);

        return response()->json(['total' => $total, 'formatted' => Rupiah::format($total)]);
    }
}
