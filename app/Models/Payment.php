<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Payment extends Model
{
    protected $fillable = [
        'id', 'order_id', 'amount', 'method', 'proof', 'paid_at', 'refunded_at', 'proof_rejected_at', 'proof_rejection_reason',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['paid_at' => 'datetime', 'refunded_at' => 'datetime', 'proof_rejected_at' => 'datetime'];
    }

    /**
     * Money that was received and kept.
     *
     * @param  Builder<Payment>  $query
     */
    public function scopeRevenue(Builder $query): void
    {
        $query->whereNotNull('paid_at')->whereNull('refunded_at');
    }

    /**
     * Transfer proofs that nobody has accepted or rejected yet.
     *
     * @param  Builder<Payment>  $query
     */
    public function scopeAwaitingReview(Builder $query): void
    {
        $query->whereNotNull('proof')->whereNull('paid_at')->whereNull('proof_rejected_at');
    }

    public function isAwaitingReview(): bool
    {
        return $this->proof !== null && $this->paid_at === null && $this->proof_rejected_at === null;
    }

    /**
     * New proofs are private. Older ones may still be on the public disk.
     */
    public static function proofDisk(string $proof): ?string
    {
        return collect(['local', 'public'])->first(fn (string $disk): bool => Storage::disk($disk)->exists($proof));
    }

    public function proofIsImage(): bool
    {
        return $this->proof !== null && ! str_ends_with(strtolower($this->proof), '.pdf');
    }

    public function orders(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
