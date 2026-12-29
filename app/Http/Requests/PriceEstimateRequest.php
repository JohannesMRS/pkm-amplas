<?php

namespace App\Http\Requests;

use App\Models\Product;
use App\Services\Pricing;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PriceEstimateRequest extends FormRequest
{
    /** @var Collection<int, Product>|null */
    private ?Collection $products = null;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Admin tetap harus bisa menimbang pesanan yang layanannya baru saja ditutup
        $service = $this->user()?->role === 'admin'
            ? Rule::exists('products', 'id')
            : Rule::exists('products', 'id')->where('is_active', true);

        return [
            'lines' => ['required', 'array', 'list', 'min:1', 'max:20'],
            'lines.*.product_id' => ['required', 'integer', $service],
            'lines.*.quantity' => ['required', 'string', 'max:10'],
        ];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            foreach ($this->lines() as $index => $line) {
                if ($error = app(Pricing::class)->quantityError($line['product'], $line['quantity'])) {
                    $validator->errors()->add("lines.{$index}.quantity", $error);
                }
            }
        }];
    }

    /**
     * @return list<array{product: Product, quantity: ?float}>
     */
    public function lines(): array
    {
        $this->products ??= Product::findMany($this->input('lines.*.product_id'))->keyBy('id');

        return array_map(fn (array $line): array => [
            'product' => $this->products[(int) $line['product_id']],
            'quantity' => Pricing::normalize($line['quantity']),
        ], $this->input('lines'));
    }
}
