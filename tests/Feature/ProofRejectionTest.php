<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProofRejectionTest extends TestCase
{
    use RefreshDatabase;

    private Order $order;

    private Payment $payment;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::disk('local')->put('payment-proofs/salah.jpg', 'isi');
        $this->order = Order::factory()->weighed()->create();
        $this->payment = $this->order->payments()->create(['amount' => 25000, 'method' => 'transfer', 'proof' => 'payment-proofs/salah.jpg']);
        $this->admin = User::factory()->admin()->create();
    }

    public function test_rejected_proof_leaves_the_queue_and_tells_the_customer_why(): void
    {
        $this->actingAs($this->admin)->get(route('admin.payments.index'))->assertSee('Tolak bukti');
        $this->reject('Nominal kurang Rp5.000')->assertSessionHasNoErrors();

        $this->assertSame(0, Order::awaitingProofReview()->count());
        $this->assertSame('pay', $this->order->fresh()->nextCustomerAction());
        Storage::disk('local')->assertExists('payment-proofs/salah.jpg');
        $this->get(route('admin.orders.show', $this->order))->assertSee('Nominal kurang Rp5.000')->assertDontSee('Tolak bukti');

        $this->actingAs($this->order->user);
        $this->get(route('customer.orders.show', $this->order))->assertSee('Nominal kurang Rp5.000');
        $this->get(route('customer.orders.index'))->assertSee('Bukti ditolak');
        $this->get('/customer')->assertSee('Bukti ditolak')->assertDontSee('Bukti sedang dicek');
    }

    public function test_a_new_proof_returns_to_the_queue(): void
    {
        $this->reject('Foto tidak terbaca');
        $this->actingAs($this->order->user)->post(route('customer.orders.paymentProof', $this->order), [
            'proof' => UploadedFile::fake()->create('baru.jpg', 20, 'image/jpeg'),
        ])->assertSessionHasNoErrors();

        $this->assertSame(1, Order::awaitingProofReview()->count());
        $this->assertSame('proof_in_review', $this->order->fresh()->nextCustomerAction());
        $this->get(route('customer.orders.show', $this->order))->assertDontSee('Foto tidak terbaca');
    }

    public function test_a_reason_is_required_and_only_admins_can_reject(): void
    {
        $this->reject('')->assertSessionHasErrors('reason');
        $this->actingAs($this->order->user)->patch(route('admin.orders.rejectProof', $this->order), ['reason' => 'x', 'proof' => 'salah.jpg'])->assertForbidden();
        $this->assertNull($this->payment->fresh()->proof_rejected_at);
    }

    public function test_a_proof_the_admin_has_not_seen_is_not_rejected(): void
    {
        $this->payment->update(['proof' => 'payment-proofs/baru.jpg']);

        $this->reject('Foto tidak terbaca')->assertSessionHasErrors('reason');
        $this->assertNull($this->payment->fresh()->proof_rejected_at);
    }

    public function test_paid_orders_can_not_be_rejected_and_payment_clears_a_rejection(): void
    {
        $this->reject('Uang belum masuk');
        $this->patch(route('admin.orders.updatePaymentStatus', $this->order), ['payment_status' => 'paid', 'method' => 'transfer'])->assertSessionHasNoErrors();
        $this->assertNull($this->payment->fresh()->proof_rejected_at);

        $this->reject('Terlambat')->assertSessionHasErrors('reason');
        $this->assertNull($this->payment->fresh()->proof_rejected_at);
    }

    private function reject(string $reason)
    {
        return $this->actingAs($this->admin)->patch(route('admin.orders.rejectProof', $this->order), ['reason' => $reason, 'proof' => 'salah.jpg']);
    }
}
