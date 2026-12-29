@php
    use App\Support\Rupiah;

    $weekTotal = $revenue->sum('amount');
    $highest = max($revenue->max('amount'), 1);
    $cashIn = $revenue->last()['amount'];
    $stages = [
        ['Menunggu dijemput', $pendingCount, 'bg-kunyit'],
        ['Sedang dicuci', $processingCount, 'bg-blau'],
        ['Siap diantar', $readyCount, 'bg-daun'],
    ];
    $largestStage = max($pendingCount, $processingCount, $readyCount, 1);
@endphp

<x-filament-panels::page>
    @if (config('laundry.is_placeholder'))
        <x-ui.notice tone="kunyit"><strong>Data usaha belum diisi.</strong> Rekening, WhatsApp, dan alamat cabang masih contoh.</x-ui.notice>
    @endif

    <div class="bento">
        <section aria-labelledby="judul-hari-ini" class="petak petak-blau di-atas-blau isolate flex flex-col overflow-hidden md:col-span-12 xl:col-span-7 xl:row-span-2">
            <svg aria-hidden="true" class="absolute top-0 -right-px -z-10 w-32 sm:w-64" viewBox="0 0 256 144" fill="none">
                <path class="fill-blau-tua" d="M256 0H72a72 72 0 0 0 0 144h184z" />
                <path class="fill-bilas" d="M256 26H76a46 46 0 0 0 0 92h180z" />
                <path class="fill-putih" d="M256 46H80a26 26 0 0 0 0 52h176z" />
                <path class="fill-kunyit" d="M256 64H84a8 8 0 0 0 0 16h172z" />
            </svg>
            <p class="text-ui text-bilas">{{ now()->translatedFormat('l') }}</p>
            <h1 id="judul-hari-ini" class="max-w-[12ch] text-h1">{{ now()->translatedFormat('j F Y') }}</h1>

            <div class="mt-10 grid grow gap-x-8 gap-y-8 sm:grid-cols-2">
                @foreach ([['Dijemput hari ini', $pickups, 'Tidak ada jemputan hari ini.'], ['Diantar hari ini', $deliveries, 'Tidak ada antaran hari ini.']] as [$heading, $orders, $emptyText])
                    <div class="flex flex-col">
                        <p class="angka-besar angka">{{ $orders->count() }}</p>
                        <h2 class="mt-3 text-h3">{{ $heading }}</h2>
                        @if ($orders->isEmpty())
                            <p class="mt-2 text-ui text-bilas">{{ $emptyText }}</p>
                        @else
                            <ul class="mt-2">
                                @foreach ($orders->take(4) as $order)
                                    <li class="flex flex-wrap items-baseline justify-between gap-x-3 border-t border-putih/25 py-2 text-ui">
                                        <span class="min-w-0 font-semibold wrap-anywhere">{{ $order->user?->name ?? 'Pelanggan terhapus' }}</span>
                                        <span class="angka text-caption text-bilas">{{ $order->order_numbers }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            @if ($orders->count() > 4)
                                <p class="border-t border-putih/25 pt-2 text-ui text-bilas">dan {{ $orders->count() - 4 }} lainnya</p>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        <section aria-labelledby="judul-timbang" class="petak petak-kunyit flex flex-wrap items-end justify-between gap-5 md:col-span-6 xl:col-span-5">
            <div>
                <p class="angka-besar angka">{{ $pendingCount }}</p>
                <h2 id="judul-timbang" class="mt-3 text-h3">Pesanan perlu ditimbang</h2>
            </div>
            <x-ui.button :href="route('admin.orders.incoming')" icon="scales">Timbang pesanan</x-ui.button>
        </section>

        <section aria-labelledby="judul-terlambat" class="petak md:col-span-6 xl:col-span-5">
            <div class="flex items-baseline justify-between gap-4">
                <h2 id="judul-terlambat" class="text-h3">Terlambat</h2>
                @if ($late->isNotEmpty())
                    <span class="angka font-judul text-h2 text-bata">{{ $late->count() }}</span>
                @endif
            </div>
            @if ($late->isEmpty())
                <p class="mt-3 flex items-center gap-2 text-ui text-daun"><x-ui.icon name="check" />Tidak ada yang terlambat.</p>
            @else
                <ul class="mt-2">
                    @foreach ($late->take(3) as $order)
                        <li class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 border-t border-garis py-2.5 text-ui">
                            <span class="min-w-0"><strong class="block font-semibold wrap-anywhere">{{ $order->user?->name ?? 'Pelanggan terhapus' }}</strong><span class="angka text-caption text-tinta-pudar">{{ $order->order_numbers }}</span></span>
                            <span class="text-caption font-semibold text-bata">Terlambat {{ $order->days_late }} hari</span>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('admin.orders.index') }}" class="flex min-h-11 items-center gap-1.5 border-t border-garis pt-2 text-ui font-semibold text-blau hover:text-blau-tua">Lihat semua transaksi<x-ui.icon name="arrow-right" class="size-4" /></a>
            @endif
        </section>

        <section aria-labelledby="judul-pendapatan" class="petak flex flex-col md:col-span-7 xl:col-span-5 xl:row-span-2">
            <h2 id="judul-pendapatan" class="text-ui font-semibold">Pendapatan 7 hari</h2>
            <p class="angka font-judul text-h1">{{ Rupiah::format($weekTotal) }}</p>
            @if ($weekTotal > 0)
                <ol aria-label="Pendapatan per hari" class="mt-12 grid grow grid-cols-7 items-end border-b border-garis-kontrol">
                    @foreach ($revenue as $day)
                        <li tabindex="0" aria-label="{{ $day['date'] }}: {{ Rupiah::format($day['amount']) }}" class="group relative flex h-full min-h-40 items-end justify-center rounded-t-kontrol hover:bg-bilas/60">
                            <span aria-hidden="true" class="w-full max-w-6 rounded-t-[4px] {{ $loop->last ? 'bg-blau' : 'bg-blau/45' }}" style="height: {{ $day['amount'] > 0 ? max(round($day['amount'] / $highest * 100, 1), 2) : 0 }}%"></span>
                            <span aria-hidden="true" class="angka pointer-events-none absolute bottom-full z-10 mb-1 hidden rounded-nota bg-tinta px-2 py-1 text-caption whitespace-nowrap text-putih group-first:left-0 group-last:right-0 group-hover:block group-focus:block">{{ $day['date'] }}<strong class="block">{{ Rupiah::format($day['amount']) }}</strong></span>
                        </li>
                    @endforeach
                </ol>
                <div aria-hidden="true" class="grid grid-cols-7 pt-1.5 text-center text-caption leading-tight text-tinta-pudar">
                    @foreach ($revenue as $day)
                        <span @class(['font-semibold text-tinta' => $loop->last])>{{ $day['day'] }}</span>
                    @endforeach
                </div>
                <details class="mt-3 text-ui">
                    <summary class="flex min-h-11 items-center font-semibold text-blau">Lihat angka per hari</summary>
                    <table class="w-full">
                        <thead class="sr-only"><tr><th>Tanggal</th><th>Pendapatan</th></tr></thead>
                        <tbody>
                            @foreach ($revenue as $day)
                                <tr class="border-t border-garis"><td class="py-1.5">{{ $day['date'] }}</td><td class="angka py-1.5 text-right">{{ Rupiah::format($day['amount']) }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </details>
            @else
                <p class="mt-2 text-ui text-tinta-pudar">Belum ada pendapatan dalam 7 hari terakhir. Angka muncul setelah pembayaran dikonfirmasi.</p>
            @endif
        </section>

        <section aria-labelledby="judul-tumpukan" class="petak md:col-span-5 xl:col-span-4">
            <h2 id="judul-tumpukan" class="text-h3">Cucian berjalan</h2>
            <ul class="mt-4 grid gap-3">
                @foreach ($stages as [$label, $count, $color])
                    <li>
                        <p class="flex items-baseline justify-between gap-3 text-ui"><span>{{ $label }}</span><strong class="angka font-judul text-h3">{{ $count }}</strong></p>
                        <div aria-hidden="true" class="rounded-l-full rounded-r-nota bg-netral-muda">
                            @if ($count > 0)
                                <div class="kain {{ $color }}" style="width: {{ round($count / $largestStage * 100, 1) }}%"></div>
                            @else
                                <div class="kain"></div>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <section aria-labelledby="judul-kas" class="petak petak-nota flex flex-col md:col-span-6 xl:col-span-3 xl:row-span-2">
            <h2 id="judul-kas" class="border-b-2 border-tinta pb-3 text-h3">Kas hari ini</h2>
            <dl class="text-ui">
                <div class="flex flex-wrap items-baseline justify-between gap-x-3 border-b border-dashed border-garis-kontrol py-3"><dt>Uang masuk</dt><dd class="angka font-medium">{{ Rupiah::format($cashIn) }}</dd></div>
                <div class="flex flex-wrap items-baseline justify-between gap-x-3 border-b border-dashed border-garis-kontrol py-3"><dt>Pengeluaran</dt><dd class="angka font-medium">{{ Rupiah::format($expensesToday) }}</dd></div>
                <div class="pt-4"><dt class="font-semibold">Selisih</dt><dd class="angka font-judul text-h2">{{ Rupiah::format($cashIn - $expensesToday) }}</dd></div>
            </dl>
            <a href="{{ route('admin.expenses.index') }}" class="mt-auto flex min-h-11 items-center gap-1.5 pt-3 text-ui font-semibold text-blau hover:text-blau-tua">Catat pengeluaran<x-ui.icon name="arrow-right" class="size-4" /></a>
        </section>

        <section aria-labelledby="judul-bukti" class="petak petak-bilas flex items-center gap-5 md:col-span-6 xl:col-span-4">
            <p class="angka-besar angka text-blau">{{ $proofCount }}</p>
            <div>
                <h2 id="judul-bukti" class="text-h3">Bukti transfer perlu dicek</h2>
                <a href="{{ route('admin.payments.index') }}" class="flex min-h-11 items-center gap-1.5 text-ui font-semibold text-blau hover:text-blau-tua">Buka pembayaran<x-ui.icon name="arrow-right" class="size-4" /></a>
            </div>
        </section>
    </div>
</x-filament-panels::page>
