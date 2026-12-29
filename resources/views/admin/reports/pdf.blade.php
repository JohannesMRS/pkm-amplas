@php
    use App\Support\Rupiah;

    $profit = $totalIncome - $totalExpense;
@endphp
<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan keuangan {{ $periode }}</title>
<style>
    @page { margin: 40px 44px 56px; }
    body { margin: 0; color: #1B2A3A; font-family: Helvetica, sans-serif; font-size: 11px; line-height: 1.4; }
    h1 { margin: 0; font-size: 24px; line-height: 1.1; }
    h2 { margin: 26px 0 6px; font-size: 14px; }
    p { margin: 0; }
    table { width: 100%; border-collapse: collapse; }
    .kop { background: #23408E; color: #FFFFFF; }
    .kop td { padding: 20px 22px; vertical-align: bottom; }
    .kop .usaha { color: #E3E8F4; font-size: 12px; }
    .kanan { text-align: right; }
    .ringkasan { background: #FBEFD0; }
    .ringkasan td { padding: 9px 22px; border-bottom: 1px dashed #76828E; font-size: 12px; }
    .ringkasan .total td { padding: 13px 22px; border-bottom: 0; font-size: 18px; font-weight: bold; }
    .rincian th { padding: 6px 8px 6px 0; border-bottom: 2px solid #1B2A3A; font-size: 10px; text-align: left; }
    .rincian td { padding: 6px 8px 6px 0; border-bottom: 1px solid #D3DADF; vertical-align: top; }
    .rincian th.kanan, .rincian td.kanan { padding-right: 0; text-align: right; }
    .rincian tr { page-break-inside: avoid; }
    .pudar { color: #53606B; }
    .kaki { position: fixed; right: 0; bottom: -34px; left: 0; color: #53606B; font-size: 9px; }
</style>
</head>
<body>
    <p class="kaki">Dicetak {{ now()->translatedFormat('j F Y, H.i') }}. Uang yang dikembalikan ke pelanggan tidak dihitung.</p>

    <table class="kop">
        <tr>
            <td><p class="usaha">Laporan keuangan</p><h1>{{ $periode }}</h1></td>
            <td class="kanan usaha">Laundry Berkah</td>
        </tr>
    </table>
    <table class="ringkasan">
        <tr><td>Pemasukan</td><td class="kanan">{{ Rupiah::format($totalIncome) }}</td></tr>
        <tr><td>Pengeluaran</td><td class="kanan">{{ Rupiah::format($totalExpense) }}</td></tr>
        <tr class="total"><td>{{ $profit < 0 ? 'Rugi' : 'Laba bersih' }}</td><td class="kanan">{{ Rupiah::format(abs($profit)) }}</td></tr>
    </table>

    <h2>Rincian pemasukan</h2>
    @if ($paidPayments->isEmpty())
        <p class="pudar">Tidak ada pembayaran yang diterima di bulan ini.</p>
    @else
        <table class="rincian">
            <thead><tr><th width="15%">Tanggal</th><th width="22%">Nomor pesanan</th><th>Pelanggan</th><th width="13%">Metode</th><th width="18%" class="kanan">Jumlah</th></tr></thead>
            <tbody>
                @foreach ($paidPayments as $payment)
                    <tr>
                        <td>{{ $payment->paid_at->translatedFormat('j M Y') }}</td>
                        <td>{{ $payment->orders->order_numbers }}</td>
                        <td>{{ $payment->orders->user->name }}</td>
                        <td>{{ $payment->method === 'cash' ? 'Tunai' : 'Transfer' }}</td>
                        <td class="kanan">{{ Rupiah::format($payment->amount) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Rincian pengeluaran</h2>
    @if ($expenses->isEmpty())
        <p class="pudar">Tidak ada pengeluaran di bulan ini.</p>
    @else
        <table class="rincian">
            <thead><tr><th width="15%">Tanggal</th><th width="22%">Kategori</th><th>Keterangan</th><th width="18%" class="kanan">Jumlah</th></tr></thead>
            <tbody>
                @foreach ($expenses as $expense)
                    <tr>
                        <td>{{ $expense->created_at->translatedFormat('j M Y') }}</td>
                        <td>{{ $expense->category }}</td>
                        <td>{{ $expense->note ?: 'Tanpa keterangan' }}</td>
                        <td class="kanan">{{ Rupiah::format($expense->amount) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
