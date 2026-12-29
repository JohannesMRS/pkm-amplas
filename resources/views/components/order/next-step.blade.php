@props(['order', 'variant' => 'secondary'])

@php($status = \App\Enums\OrderStatus::from($order->status))

{{-- Tombol langkah berikutnya untuk admin. --}}
@if ($status === \App\Enums\OrderStatus::Pending)
    <x-ui.button :$variant :href="route('admin.orders.incoming', ['pesanan' => $order->id])" icon="scales" aria-label="Timbang pesanan {{ $order->order_numbers }}">Timbang</x-ui.button>
@elseif ($status->nextAction())
    <form method="POST" action="{{ route('admin.orders.advance', $order) }}">
        @csrf
        <input type="hidden" name="from" value="{{ $order->status }}">
        <x-ui.button :$variant :icon="$status->next()->icon()" aria-label="{{ $status->nextAction() }}, pesanan {{ $order->order_numbers }}">{{ $status->nextAction() }}</x-ui.button>
    </form>
@endif
