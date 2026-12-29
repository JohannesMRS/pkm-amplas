<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use PHPUnit\Framework\TestCase;

class OrderStatusTest extends TestCase
{
    public function test_labels_are_written_for_customers(): void
    {
        $this->assertSame('Menunggu dijemput', OrderStatus::from('pending')->label());
        $this->assertSame('Sedang dicuci', OrderStatus::from('proccessing')->label());
        $this->assertSame('Belum dibayar', PaymentStatus::from('unpaid')->label());
    }

    public function test_pending_orders_can_only_move_on_by_weighing(): void
    {
        $this->assertNull(OrderStatus::Pending->next());
    }

    public function test_next_status_follows_the_washing_steps(): void
    {
        $this->assertSame(OrderStatus::Ready, OrderStatus::Processing->next());
        $this->assertSame(OrderStatus::Completed, OrderStatus::Ready->next());
        $this->assertNull(OrderStatus::Completed->next());
        $this->assertNull(OrderStatus::Canceled->next());
    }
}
