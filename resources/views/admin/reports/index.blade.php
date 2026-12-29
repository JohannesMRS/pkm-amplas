@extends('layouts.admin')

@section('title', 'Laporan '.$periode)
@section('modern', '1')

@php
    use App\Support\Rupiah;

    $profit = $totalIncome - $totalExpense;
    $largest = max($totalIncome, $totalExpense, 1);
@endphp

@section('content')
<div class="bento">
    <x-brand.kepala :title="$periode" eyebrow="Laporan keuangan" class="md:col-span-12 xl:col-span-8">
        <x-slot:action>
            <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-end gap-3">
                <label class="grid gap-1.5 text-ui font-semibold">Bulan
                    <span class="relative text-tinta"><select name="month" class="kontrol min-w-48 appearance-none pr-10 font-normal">
                        @foreach ($months as $value => $label)
                            <option value="{{ $value }}" @selected($value === $month)>{{ $label }}</option>
                        @endforeach
                    </select><x-ui.icon name="caret-down" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2" /></span></label>
                <x-ui.button variant="secondary">Tampilkan</x-ui.button>
            </form>
        </x-slot:action>
    </x-brand.kepala>

    <section aria-labelledby="judul-laba" class="petak petak-kunyit flex flex-col items-start md:col-span-12 xl:col-span-4">
        <h2 id="judul-laba" class="text-h3">{{ $profit < 0 ? 'Rugi' : 'Laba bersih' }}</h2>
        <p class="angka mt-2 font-judul text-h1">{{ Rupiah::format(abs($profit)) }}</p>
        <p class="mt-1 text-ui">Pemasukan dikurangi pengeluaran.</p>
        <x-ui.button :href="route('admin.reports.export', ['month' => $month])" icon="receipt" class="mt-4 xl:mt-auto">Unduh PDF</x-ui.button>
    </section>

    <section aria-labelledby="judul-arus" class="petak md:col-span-12 lg:col-span-6">
        <h2 id="judul-arus" class="text-h3">Masuk dan keluar</h2>
        <dl class="mt-4 grid gap-4 text-ui">
            @foreach ([['Pemasukan', $totalIncome, 'bg-blau'], ['Pengeluaran', $totalExpense, 'bg-kunyit']] as [$label, $amount, $band])
                <div>
                    <dt class="flex flex-wrap justify-between gap-x-4"><span>{{ $label }}</span><span class="angka font-semibold">{{ Rupiah::format($amount) }}</span></dt>
                    <dd aria-hidden="true" class="mt-1.5 rounded-l-full rounded-r-nota bg-netral-muda">@if ($amount > 0)<div class="kain {{ $band }}" style="width: {{ round($amount / $largest * 100, 1) }}%"></div>@else<div class="h-9"></div>@endif</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <section aria-labelledby="judul-kategori" class="petak petak-bilas md:col-span-12 lg:col-span-6">
        <h2 id="judul-kategori" class="text-h3">Pengeluaran per kategori</h2>
        @if ($expensesByCategory->isEmpty())
            <p class="mt-2 text-ui text-tinta-pudar">Tidak ada pengeluaran di bulan ini.</p>
        @else
            <dl class="mt-3 text-ui">
                @foreach ($expensesByCategory as $category => $amount)
                    <div class="flex flex-wrap justify-between gap-x-4 border-t border-garis-kontrol/40 py-2.5"><dt class="min-w-0 wrap-anywhere">{{ $category }}</dt><dd class="angka font-semibold">{{ Rupiah::format($amount) }}</dd></div>
                @endforeach
            </dl>
        @endif
    </section>

    <section aria-labelledby="judul-masuk" class="petak md:col-span-12">
        <h2 id="judul-masuk" class="text-h2">Rincian pemasukan</h2>
        @if ($paidPayments->isEmpty())
            <p class="mt-2 text-ui text-tinta-pudar">Tidak ada pembayaran yang diterima di bulan ini.</p>
        @else
            <x-ui.table :headers="['Pelanggan', 'Tanggal', 'Metode', 'Jumlah']" caption="Pemasukan {{ $periode }}" class="mt-3">
                @foreach ($paidPayments as $payment)
                    <tr role="row">
                        <td role="cell" data-label="Pelanggan"><a href="{{ route('admin.orders.show', $payment->order_id) }}" class="inline-flex min-h-11 flex-col justify-center font-semibold hover:text-blau hover:underline">{{ $payment->orders->user->name }}<span class="angka text-caption font-normal text-tinta-pudar">{{ $payment->orders->order_numbers }}</span></a></td>
                        <td role="cell" data-label="Tanggal" class="angka">{{ $payment->paid_at->translatedFormat('j M Y') }}</td>
                        <td role="cell" data-label="Metode">{{ $payment->method === 'cash' ? 'Tunai' : 'Transfer' }}</td>
                        <td role="cell" data-label="Jumlah" class="angka font-semibold">{{ Rupiah::format($payment->amount) }}</td>
                    </tr>
                @endforeach
            </x-ui.table>
        @endif
    </section>

    <section aria-labelledby="judul-keluar" class="petak md:col-span-12">
        <h2 id="judul-keluar" class="text-h2">Rincian pengeluaran</h2>
        @if ($expenses->isEmpty())
            <p class="mt-2 text-ui text-tinta-pudar">Tidak ada pengeluaran di bulan ini.</p>
        @else
            <x-ui.table :headers="['Kategori', 'Tanggal', 'Keterangan', 'Jumlah']" caption="Pengeluaran {{ $periode }}" class="mt-3">
                @foreach ($expenses as $expense)
                    <tr role="row">
                        <td role="cell" data-label="Kategori" class="font-semibold">{{ $expense->category }}</td>
                        <td role="cell" data-label="Tanggal" class="angka">{{ $expense->created_at->translatedFormat('j M Y') }}</td>
                        <td role="cell" data-label="Keterangan">{{ $expense->note ?: 'Tanpa keterangan' }}</td>
                        <td role="cell" data-label="Jumlah" class="angka font-semibold">{{ Rupiah::format($expense->amount) }}</td>
                    </tr>
                @endforeach
            </x-ui.table>
        @endif
    </section>
</div>
@endsection
