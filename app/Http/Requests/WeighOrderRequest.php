<?php

namespace App\Http\Requests;

use App\Enums\PricingType;
use Illuminate\Validation\Validator;

class WeighOrderRequest extends PriceEstimateRequest
{
    public function after(): array
    {
        return [...parent::after(), function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $kiloLines = array_filter($this->lines(), fn (array $line): bool => $line['product']->pricing_type === PricingType::Kiloan);

            if (count($kiloLines) > 1) {
                $validator->errors()->add('lines', 'Satu pesanan hanya boleh berisi satu layanan kiloan.');
            }
        }];
    }
}
