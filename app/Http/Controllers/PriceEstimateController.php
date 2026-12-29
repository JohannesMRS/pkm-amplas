<?php

namespace App\Http\Controllers;

use App\Http\Requests\PriceEstimateRequest;
use App\Services\Pricing;
use App\Support\Rupiah;
use Illuminate\Http\JsonResponse;

class PriceEstimateController extends Controller
{
    public function __invoke(PriceEstimateRequest $request, Pricing $pricing): JsonResponse
    {
        $subtotals = array_map(fn (array $line): float => $pricing->subtotal($line['product'], $line['quantity']), $request->lines());
        $total = array_sum($subtotals);

        return response()->json([
            'total' => $total,
            'formatted' => Rupiah::format($total),
            'lines' => array_map(Rupiah::format(...), $subtotals),
        ]);
    }
}
