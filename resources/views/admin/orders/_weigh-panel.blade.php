@php
    use App\Enums\PricingType;

    $isRetry = (int) old('order_id') === $order->id;
    $first = $order->product_id ?? $products->first()?->id;
    $lines = $isRetry && is_array(old('lines'))
        ? array_values(array_map(fn ($line) => ['product_id' => (int) ($line['product_id'] ?? 0), 'quantity' => (string) ($line['quantity'] ?? '')], old('lines')))
        : [['product_id' => $first, 'quantity' => $order->estimated_quantity ? str_replace('.', ',', $order->estimated_quantity) : '']];
    $pieces = $products->where('pricing_type', PricingType::Satuan);
    $groups = $products->groupBy(fn ($product) => $product->pricing_type->value)->sortKeys();
@endphp

<form method="POST" action="{{ route('admin.orders.process', $order) }}"
      x-data="weighForm(@js(['url' => route('price.estimate'), 'units' => $products->pluck('unit', 'id'), 'lines' => $lines]))"
      class="petak petak-nota">
    @csrf
    <input type="hidden" name="order_id" value="{{ $order->id }}">
    <h3 class="border-b-2 border-tinta pb-3 text-h3">Hasil timbang</h3>

    <template x-for="(line, index) in lines" :key="line.key">
        <div x-bind:data-baris="line.key" class="grid grid-cols-[minmax(0,1fr)_auto] items-end gap-3 border-b border-dashed border-garis-kontrol py-3">
            <label class="col-span-2 grid gap-1 text-caption font-semibold">
                <span x-text="index === 0 ? 'Layanan utama' : 'Tambahan satuan'"></span>
                <span class="relative">
                    <select x-bind:name="`lines[${index}][product_id]`" x-model.number="line.product_id" x-on:change="schedule()" required class="kontrol appearance-none pr-10 font-normal">
                        @foreach ($groups as $type => $group)
                            <optgroup label="{{ PricingType::from($type)->label() }}" @if ($type === PricingType::Kiloan->value) x-bind:disabled="index > 0" @endif>
                                @foreach ($group as $product)
                                    <option value="{{ $product->id }}" x-bind:selected="line.product_id === {{ $product->id }}">{{ $product->name }}, {{ $product->priceLabel() }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <x-ui.icon name="caret-down" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2" />
                </span>
            </label>
            <label class="grid gap-1 text-caption font-semibold">
                <span x-text="unit(line) === 'kg' ? 'Berat' : 'Jumlah'"></span>
                <span class="flex items-center gap-2"><input type="text" inputmode="decimal" maxlength="10" autocomplete="off" required x-bind:name="`lines[${index}][quantity]`" x-model="line.quantity" x-on:input="schedule()" class="kontrol angka max-w-28 font-normal"><span class="text-ui" x-text="unit(line)"></span></span>
            </label>
            <span class="flex min-h-11 items-center justify-end gap-2">
                <span class="angka text-ui font-semibold" x-text="line.subtotal"></span>
                <button type="button" x-show="index > 0" x-on:click="remove(line.key)" x-bind:aria-label="`Hapus tambahan ${index}`" class="grid size-11 place-items-center rounded-kontrol text-bata hover:bg-bata-muda"><x-ui.icon name="x" /></button>
            </span>
        </div>
    </template>

    @if ($isRetry)
        @foreach (collect($errors->get('lines*'))->flatten()->unique() as $message)
            <p class="mt-3 flex items-start gap-1.5 text-ui font-medium text-bata"><x-ui.icon name="warning-circle" class="mt-0.5" />{{ $message }}</p>
        @endforeach
    @endif

    @if ($pieces->isNotEmpty())
        <button type="button" x-ref="tambah" x-show="lines.length < 20" x-on:click="add({{ $pieces->first()->id }})" class="mt-2 flex min-h-11 items-center gap-1.5 text-ui font-semibold text-blau hover:text-blau-tua"><x-ui.icon name="plus" />Tambah satuan</button>
    @endif

    <div aria-live="polite" class="mt-2">
        <p class="flex flex-wrap items-baseline justify-between gap-x-4"><span class="text-ui font-semibold">Total</span><span class="angka font-judul text-h2" x-text="total || 'Isi jumlahnya'"></span></p>
        <p class="text-ui text-bata" x-text="message"></p>
    </div>
    <x-ui.button icon="check" class="mt-4 w-full">Simpan dan kirim tagihan</x-ui.button>
</form>
