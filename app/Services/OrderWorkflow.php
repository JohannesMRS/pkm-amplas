<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Every change of an order's status. The order is locked first, so a double click can not count twice.
 */
class OrderWorkflow
{
    public function __construct(private Pricing $pricing) {}

    /**
     * Turns the weighed laundry into the bill and starts the washing.
     *
     * @param  list<array{product: Product, quantity: float}>  $lines
     */
    public function weigh(Order $order, array $lines, User $admin): Order
    {
        return $this->locked($order, function (Order $order) use ($lines, $admin): void {
            if ($order->status !== OrderStatus::Pending->value) {
                throw ValidationException::withMessages(['lines' => "Pesanan {$order->order_numbers} sudah ditimbang atau dibatalkan."]);
            }

            $order->orderDetails()->delete();
            $total = 0;

            foreach ($lines as ['product' => $product, 'quantity' => $quantity]) {
                $subtotal = $this->pricing->subtotal($product, $quantity);
                $total += $subtotal;

                $order->orderDetails()->create([
                    'user_id' => $order->user_id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);
            }

            $order->total_price = $total;
            $this->moveTo($order, OrderStatus::Processing, $admin);
        });
    }

    /**
     * Moves the order one step, but only when it still has the status the admin saw.
     */
    public function advance(Order $order, string $from, User $admin): Order
    {
        return $this->locked($order, function (Order $order) use ($from, $admin): void {
            $next = OrderStatus::from($order->status)->next();

            if ($order->status !== $from || $next === null) {
                throw ValidationException::withMessages(['status' => "Status {$order->order_numbers} sudah berubah. Periksa lagi sebelum melanjutkan."]);
            }

            $this->moveTo($order, $next, $admin);
        });
    }

    /**
     * Repairs a wrong status. Going back to waiting removes the bill, because the order is weighed again.
     */
    public function correct(Order $order, OrderStatus $status, User $admin): Order
    {
        return $this->locked($order, function (Order $order) use ($status, $admin): void {
            if ($order->status === $status->value) {
                return;
            }

            $needsBill = in_array($status, [OrderStatus::Processing, OrderStatus::Ready, OrderStatus::Completed], true);

            if ($needsBill && $order->total_price <= 0) {
                throw ValidationException::withMessages(['status' => 'Timbang pesanan ini dulu, tagihannya belum ada.']);
            }

            if ($status === OrderStatus::Pending) {
                if ($order->payment_status !== PaymentStatus::Unpaid->value) {
                    throw ValidationException::withMessages(['status' => 'Ubah pembayaran menjadi belum dibayar dulu sebelum menimbang ulang.']);
                }

                $order->orderDetails()->delete();
                $order->total_price = 0;
            }

            $this->moveTo($order, $status, $admin);
        });
    }

    public function cancelByCustomer(Order $order, User $customer): Order
    {
        return $this->locked($order, function (Order $order) use ($customer): void {
            if ($order->status !== OrderStatus::Pending->value) {
                throw ValidationException::withMessages(['cancel' => 'Pesanan yang sudah diproses tidak dapat dibatalkan.']);
            }

            $this->moveTo($order, OrderStatus::Canceled, $customer);
        });
    }

    /**
     * @param  Closure(Order): void  $change
     */
    private function locked(Order $order, Closure $change): Order
    {
        return DB::transaction(function () use ($order, $change): Order {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            $change($order);

            return $order;
        });
    }

    private function moveTo(Order $order, OrderStatus $status, User $user): void
    {
        $order->status = $status->value;
        $order->save();
        $order->order_status_histories()->create(['status' => $status->value, 'changed_by' => $user->id]);
    }
}
