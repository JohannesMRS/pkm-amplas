<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::where('is_active', true)
            ->orderBy('price')
            ->get()
            ->groupBy(fn (Product $product) => $product->pricing_type->value)
            ->sortKeys();

        [$orderUrl, $orderLabel] = match ($request->user()?->role) {
            'admin' => [route('admin.dashboard'), 'Buka dashboard'],
            'customer' => [route('customer.orders.create'), 'Jemput cucian saya'],
            default => [route('register'), 'Jemput cucian saya'],
        };

        return view('index', compact('products', 'orderUrl', 'orderLabel'));
    }
}
