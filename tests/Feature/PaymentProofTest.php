<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentProofTest extends TestCase
{
    use RefreshDatabase;

    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');
        $this->order = Order::factory()->weighed()->create();
    }

    public function test_new_proofs_are_private_and_replace_the_old_file(): void
    {
        $this->actingAs($this->order->user);
        $this->upload();
        $first = $this->order->payments()->sole()->proof;
        Storage::disk('local')->assertExists($first);
        $this->assertSame([], Storage::disk('public')->allFiles());

        $this->upload();
        Storage::disk('local')->assertMissing($first)->assertExists($this->order->payments()->sole()->proof);
    }

    public function test_only_the_owner_and_admins_can_open_a_proof(): void
    {
        $url = route('orders.proof', $this->order);
        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs($this->order->user)->get($url)->assertNotFound();
        $this->upload();

        $response = $this->get($url)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    }

    public function test_old_public_proofs_stay_readable_and_can_be_moved_repeatedly(): void
    {
        Storage::disk('public')->put('payment-proofs/lama.jpg', 'isi');
        $this->order->payments()->create(['amount' => 25000, 'method' => 'transfer', 'proof' => 'payment-proofs/lama.jpg']);
        $this->actingAs($this->order->user)->get(route('orders.proof', $this->order))->assertOk();

        $this->artisan('payments:privatize-proofs')->assertSuccessful();
        $this->artisan('payments:privatize-proofs')->assertSuccessful();

        Storage::disk('public')->assertMissing('payment-proofs/lama.jpg');
        Storage::disk('local')->assertExists('payment-proofs/lama.jpg', 'isi');
    }

    private function upload(): void
    {
        $this->post(route('customer.orders.paymentProof', $this->order), ['proof' => UploadedFile::fake()->create('bukti.jpg', 20, 'image/jpeg')])
            ->assertSessionHasNoErrors();
    }
}
