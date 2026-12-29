<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Every change of an order's payment. Payment records and proofs are never deleted.
 */
class PaymentLedger
{
    public function markPaid(Order $order, string $method): void
    {
        $this->locked($order, function (Order $order, ?Payment $payment) use ($method): void {
            if ($order->total_price <= 0 || $order->status === OrderStatus::Canceled->value) {
                $this->refuse('Pesanan ini belum ditimbang atau sudah dibatalkan, jadi belum bisa ditandai lunas.');
            }

            ($payment ?? $order->payments()->make())->fill([
                'amount' => $order->total_price,
                'method' => $method,
                'paid_at' => $payment?->paid_at ?? now(),
                'refunded_at' => null,
                'proof_rejected_at' => null,
                'proof_rejection_reason' => null,
            ])->save();

            $order->update(['payment_status' => PaymentStatus::Paid->value]);
        });
    }

    public function markUnpaid(Order $order): void
    {
        $this->locked($order, function (Order $order, ?Payment $payment): void {
            $payment?->update(['paid_at' => null, 'refunded_at' => null]);
            $order->update(['payment_status' => PaymentStatus::Unpaid->value]);
        });
    }

    public function markRefunded(Order $order): void
    {
        $this->locked($order, function (Order $order, ?Payment $payment): void {
            if ($order->payment_status !== PaymentStatus::Paid->value || ! $payment?->paid_at) {
                $this->refuse('Hanya pesanan yang sudah lunas yang bisa dikembalikan uangnya.');
            }

            $payment->update(['refunded_at' => now()]);
            $order->update(['payment_status' => PaymentStatus::Refunded->value]);
        });
    }

    /**
     * Sends a proof back to the customer. The file stays until the customer uploads a new one.
     *
     * @param  string  $seenProof  file name of the proof the admin looked at, because the customer may have replaced it
     */
    public function rejectProof(Order $order, string $seenProof, string $reason): void
    {
        $this->locked($order, function (Order $order) use ($seenProof, $reason): void {
            $payment = $order->payments()->awaitingReview()->latest('id')->first();

            if ($order->payment_status !== PaymentStatus::Unpaid->value || ! $payment || basename($payment->proof) !== $seenProof) {
                throw ValidationException::withMessages(['reason' => 'Bukti ini sudah diproses atau sudah diganti pelanggan. Periksa lagi bukti yang terbaru.']);
            }

            $payment->update(['proof_rejected_at' => now(), 'proof_rejection_reason' => $reason]);
        });
    }

    /**
     * @param  Closure(Order, ?Payment): void  $change
     */
    private function locked(Order $order, Closure $change): void
    {
        DB::transaction(function () use ($order, $change): void {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            $change($order, $order->payments()->latest('id')->first());
        });
    }

    private function refuse(string $message): never
    {
        throw ValidationException::withMessages(['payment_status' => $message]);
    }
}
