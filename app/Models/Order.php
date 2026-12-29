<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 'order_numbers', 'user_id', 'status', 'total_price', 'payment_status', 'pickup_date', 'delivery_date', 'note',
        'product_id', 'estimated_quantity', 'pickup_label', 'pickup_address', 'pickup_latitude', 'pickup_longitude',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['pickup_date' => 'date', 'delivery_date' => 'date', 'estimated_quantity' => 'float'];
    }

    /**
     * The service the customer asked for. What is charged is in orderDetails.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Unpaid orders with a transfer proof that an admin has to compare.
     *
     * @param  Builder<Order>  $query
     */
    public function scopeAwaitingProofReview(Builder $query): void
    {
        $query->where('payment_status', 'unpaid')
            ->where('status', '!=', 'canceled')
            ->whereHas('payments', fn (Builder $payments) => $payments->awaitingReview());
    }

    /**
     * What the customer has to do or wait for: 'pay', 'proof_in_review' or nothing.
     */
    public function nextCustomerAction(): ?string
    {
        if ($this->status === 'canceled' || $this->payment_status !== 'unpaid' || $this->total_price <= 0) {
            return null;
        }

        return $this->payments->contains(fn (Payment $payment): bool => $payment->isAwaitingReview()) ? 'proof_in_review' : 'pay';
    }

    /**
     * Why the last proof was refused, as long as the customer still has to send a better one.
     */
    public function proofRejectionReason(): ?string
    {
        return $this->nextCustomerAction() === 'pay' ? $this->payments->sortBy('id')->last()?->proof_rejection_reason : null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function order_status_histories(): HasMany
    {
        return $this->hasMany(Order_status_history::class);
    }
}
