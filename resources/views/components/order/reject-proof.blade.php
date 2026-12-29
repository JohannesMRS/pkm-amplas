@props(['order'])

@php
    $payment = $order->payments->sortBy('id')->last(fn ($payment) => $payment->isAwaitingReview());
    $id = "tolak-{$order->id}";
    $isRetry = (int) old('rejected_order') === $order->id;
@endphp

{{-- Tombol dan dialog untuk menolak bukti transfer. Alasannya dibaca pelanggan. --}}
<div x-data="{ alasan: @js($isRetry ? (string) old('reason') : '') }">
    <x-ui.button type="button" variant="secondary" icon="x" aria-haspopup="dialog" aria-label="Tolak bukti pesanan {{ $order->order_numbers }}" x-on:click="$dispatch('open-dialog', '{{ $id }}')">Tolak bukti</x-ui.button>

    <x-ui.dialog :id="$id" title="Tolak bukti ini?" confirm="Tolak bukti" form="form-{{ $id }}">
        <p>{{ $order->user->name }} akan melihat alasannya dan diminta mengirim bukti baru.</p>
        <form id="form-{{ $id }}" method="POST" action="{{ route('admin.orders.rejectProof', $order) }}" class="mt-4 text-tinta" @if ($isRetry && $errors->has('reason')) x-init="$nextTick(() => $dispatch('open-dialog', '{{ $id }}'))" @endif>
            @csrf @method('PATCH')
            <input type="hidden" name="rejected_order" value="{{ $order->id }}">
            <input type="hidden" name="proof" value="{{ basename($payment->proof) }}">
            <div class="flex flex-wrap gap-2">
                @foreach (['Uang belum masuk ke rekening.', 'Nominal tidak sesuai tagihan.', 'Foto bukti tidak terbaca.'] as $reason)
                    <button type="button" x-on:click="alasan = @js($reason)" x-bind:aria-pressed="(alasan === @js($reason)).toString()" class="min-h-11 rounded-kontrol border border-garis-kontrol px-3 text-ui hover:bg-bilas aria-pressed:border-blau aria-pressed:bg-bilas aria-pressed:font-semibold">{{ $reason }}</button>
                @endforeach
            </div>
            <label class="mt-4 grid gap-1.5 text-ui font-semibold">Alasan untuk pelanggan
                <textarea name="reason" required maxlength="255" x-model="alasan" class="kontrol min-h-24 font-normal"></textarea></label>
            @if ($isRetry && $errors->has('reason'))
                <p class="mt-1.5 flex items-start gap-1.5 text-caption font-medium text-bata"><x-ui.icon name="warning-circle" class="mt-0.5 size-4" />{{ $errors->first('reason') }}</p>
            @endif
        </form>
    </x-ui.dialog>
</div>
