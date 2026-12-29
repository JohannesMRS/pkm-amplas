@php
    $groups = [
        '' => [
            ['Dashboard', 'house', 'admin.dashboard', 'admin.dashboard'],
        ],
        'Pesanan' => [
            ['Pesanan masuk', 'scales', 'admin.orders.incoming', 'admin.orders.incoming'],
            ['Transaksi', 'list', 'admin.orders.index', 'admin.orders.index'],
        ],
        'Keuangan' => [
            ['Pembayaran', 'credit-card', 'admin.payments.index', 'admin.payments.*'],
            ['Pengeluaran', 'wallet', 'admin.expenses.index', 'admin.expenses.*'],
            ['Laporan', 'chart-bar', 'admin.reports.index', 'admin.reports.*'],
        ],
        'Pengguna' => [
            ['Pelanggan', 'users', 'admin.customers.index', 'admin.customers.*'],
            ['Karyawan', 'identification-badge', 'admin.employees.index', 'admin.employees.*'],
        ],
    ];
@endphp

@foreach ($groups as $group => $items)
    <div class="mt-5 first:mt-0">
        @if ($group)
            <p @class(['px-3 pb-1 text-caption text-tinta-pudar', 'md:max-lg:hidden' => $ringkas])>{{ $group }}</p>
        @endif
        @foreach ($items as [$label, $icon, $route, $pattern])
            <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif
               @class([
                   'flex min-h-11 items-center gap-3 rounded-kontrol px-3 text-ui font-medium hover:bg-bilas hover:text-blau aria-[current=page]:bg-blau aria-[current=page]:font-semibold aria-[current=page]:text-putih',
                   'md:max-lg:flex-col md:max-lg:justify-center md:max-lg:gap-1 md:max-lg:px-1 md:max-lg:py-2 md:max-lg:text-center md:max-lg:text-caption' => $ringkas,
               ])>
                <x-ui.icon :name="$icon" />{{ $label }}
            </a>
        @endforeach
    </div>
@endforeach
