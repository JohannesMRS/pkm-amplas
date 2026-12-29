<?php

namespace Tests\Feature;

use App\Models\Order;
use Tests\TestCase;

class ComponentTest extends TestCase
{
    public function test_order_status_shows_text_and_a_decorative_icon(): void
    {
        $this->blade('<x-order.status status="proccessing" />')
            ->assertSee('Sedang dicuci')
            ->assertSee('aria-hidden="true"', false);
    }

    public function test_payment_status_shows_text(): void
    {
        $this->blade('<x-order.payment-status status="unpaid" />')->assertSee('Belum dibayar');
    }

    public function test_invalid_field_points_to_its_error_message(): void
    {
        $this->withViewErrors(['email' => 'Email wajib diisi.'])
            ->blade('<x-ui.field name="email" label="Email" hint="Contoh: nama@email.com"><x-ui.input type="email" /></x-ui.field>')
            ->assertSee('for="email"', false)
            ->assertSee('id="email"', false)
            ->assertSee('name="email"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="email-hint email-error"', false)
            ->assertSee('id="email-error"', false)
            ->assertSee('Email wajib diisi.');
    }

    public function test_valid_field_is_not_marked_invalid(): void
    {
        $this->withViewErrors([])
            ->blade('<x-ui.field name="name" label="Nama"><x-ui.input value="Budi" /></x-ui.field>')
            ->assertSee('value="Budi"', false)
            ->assertDontSee('aria-invalid', false)
            ->assertDontSee('aria-describedby', false);
    }

    public function test_array_field_names_get_usable_ids_and_errors(): void
    {
        $this->withViewErrors(['lines.0.quantity' => 'Berat wajib diisi.'])
            ->blade('<x-ui.field name="lines[0][quantity]" label="Berat"><x-ui.input /></x-ui.field>')
            ->assertSee('id="lines-0-quantity"', false)
            ->assertSee('name="lines[0][quantity]"', false)
            ->assertSee('Berat wajib diisi.');
    }

    public function test_error_summary_links_to_each_invalid_field(): void
    {
        $this->withViewErrors(['email' => 'Email wajib diisi.'])
            ->blade('<x-ui.error-summary />')
            ->assertSee('role="alert"', false)
            ->assertSee('href="#email"', false);
    }

    public function test_nota_without_total_is_waiting_to_be_weighed(): void
    {
        $this->blade('<x-order.nota :lines="[]" :total="null" />')->assertSee('Menunggu ditimbang');
    }

    public function test_nota_lists_lines_and_total(): void
    {
        $lines = [['name' => 'Cuci Setrika', 'quantity' => 7.5, 'unit' => 'kg', 'subtotal' => 27500]];

        $this->blade('<x-order.nota :lines="$lines" :total="27500" />', ['lines' => $lines])
            ->assertSee('Cuci Setrika')
            ->assertSee('7,5 kg')
            ->assertSee('Rp27.500')
            ->assertDontSee('Menunggu ditimbang');
    }

    public function test_track_marks_only_the_current_step(): void
    {
        $html = (string) $this->blade('<x-order.track :order="$order" />', ['order' => new Order(['status' => 'proccessing'])]);

        $this->assertSame(1, substr_count($html, 'aria-current="step"'));
        $this->assertMatchesRegularExpression('/aria-current="step"[^>]*>.*?Sedang dicuci/s', $html);
    }

    public function test_canceled_order_has_no_current_step(): void
    {
        $this->blade('<x-order.track :order="$order" />', ['order' => new Order(['status' => 'canceled'])])
            ->assertSee('Dibatalkan')
            ->assertDontSee('aria-current="step"', false);
    }

    public function test_button_renders_a_link_when_given_a_url(): void
    {
        $this->blade('<x-ui.button href="/pesan">Pesan</x-ui.button>')->assertSee('<a href="/pesan"', false);
        $this->blade('<x-ui.button>Simpan</x-ui.button>')->assertSee('type="submit"', false);
    }

    public function test_dialog_confirms_the_given_form(): void
    {
        $this->blade('<x-ui.dialog id="batal" title="Batalkan pesanan?" confirm="Ya, batalkan" form="form-batal">Tidak bisa diulang.</x-ui.dialog>')
            ->assertSee('<dialog', false)
            ->assertSee('aria-labelledby="batal-title"', false)
            ->assertSee('form="form-batal"', false)
            ->assertSee('Tidak bisa diulang.');
    }
}
