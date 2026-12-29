<?php

namespace App\Models;

use App\Enums\PricingType;
use App\Support\Rupiah;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    /** @var array<string, string> */
    protected $attributes = ['pricing_type' => 'kiloan'];

    protected $fillable = [
        'id',
        'name', // jenis layanan (cuci kering, )
        'description',
        'price',
        'unit',
        'is_active',
        'pricing_type',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['pricing_type' => PricingType::class];
    }

    public function priceLabel(): string
    {
        return Rupiah::format($this->price).($this->pricing_type === PricingType::Satuan
            ? " per {$this->unit}"
            : ' sampai '.config('laundry.min_weight').' kg');
    }

    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }
}
