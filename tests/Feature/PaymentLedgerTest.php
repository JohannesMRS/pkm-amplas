<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentLedgerTest extends TestCase
{
    use RefreshDatabase;

    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        $this->order = Order::factory()->weighed(40000)->create();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_admin_chooses_how_the_order_was_paid(): void
    {
        $this->mark('paid')->assertSessionHasErrors('method');
        $this->mark('paid', 'cash')->assertSessionHasNoErrors();

        $payment = $this->order->payments()->sole();
        $this->assertSame('cash', $payment->method);
        $this->assertEquals(40000, $payment->amount);
        $this->assertNotNull($payment->paid_at);
        $this->assertSame('paid', $this->order->fresh()->payment_status);
    }

    public function test_undoing_a_payment_keeps_the_record_and_its_proof(): void
    {
        $this->order->payments()->create(['amount' => 40000, 'method' => 'transfer', 'proof' => 'payment-proofs/a.jpg']);
        $this->mark('paid', 'transfer');
        $this->mark('unpaid');

        $payment = $this->order->payments()->sole();
        $this->assertSame('payment-proofs/a.jpg', $payment->proof);
        $this->assertNull($payment->paid_at);
        $this->assertEquals(0, Payment::revenue()->sum('amount'));
    }

    public function test_refund_leaves_the_history_but_not_the_revenue(): void
    {
        $this->mark('paid', 'cash');
        $this->assertEquals(40000, $this->reportedIncome());

        $this->mark('refunded')->assertSessionHasNoErrors();
        $payment = $this->order->payments()->sole();
        $this->assertNotNull($payment->paid_at);
        $this->assertNotNull($payment->refunded_at);
        $this->assertEquals(0, $this->reportedIncome());

        $this->mark('paid', 'cash');
        $this->assertNull($payment->fresh()->refunded_at);
        $this->assertEquals(40000, $this->reportedIncome());
    }

    public function test_impossible_payment_changes_are_refused(): void
    {
        $this->mark('refunded')->assertSessionHasErrors('payment_status');

        $this->order->update(['status' => 'pending', 'total_price' => 0]);
        $this->mark('paid', 'cash')->assertSessionHasErrors('payment_status');
        $this->assertSame('unpaid', $this->order->fresh()->payment_status);
    }

    public function test_queue_only_holds_proofs_that_need_checking(): void
    {
        $this->order->payments()->create(['amount' => 40000, 'method' => 'transfer', 'proof' => 'payment-proofs/a.jpg']);
        $canceled = Order::factory()->weighed()->create(['status' => 'canceled']);
        $canceled->payments()->create(['amount' => 1, 'method' => 'transfer', 'proof' => 'payment-proofs/b.jpg']);

        $page = $this->get('/admin/payments');
        $this->assertSame([$this->order->id], $page->viewData('queue')->pluck('id')->all());
        $this->assertCount(0, $page->viewData('payments'));

        $this->mark('paid', 'transfer');
        $page = $this->get('/admin/payments');
        $this->assertCount(0, $page->viewData('queue'));
        $this->assertCount(1, $page->viewData('payments'));
    }

    private function reportedIncome(): float
    {
        return (float) $this->get('/admin/reports')->viewData('totalIncome');
    }

    private function mark(string $status, ?string $method = null)
    {
        return $this->patch(route('admin.orders.updatePaymentStatus', $this->order), ['payment_status' => $status, 'method' => $method]);
    }
}
