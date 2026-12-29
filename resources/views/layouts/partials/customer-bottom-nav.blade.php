@php
    $items = [
        ['Beranda', 'house', 'customer.dashboard', request()->routeIs('filament.customer.*')],
        ['Pesan', 'plus', 'customer.orders.create', request()->routeIs('customer.orders.create')],
        ['Pesanan', 'receipt', 'customer.orders.index', request()->routeIs('customer.orders.index', 'customer.orders.show')],
        ['Akun', 'user', 'profile.edit', request()->routeIs('profile.*', 'customer.addresses.*')],
    ];
@endphp

<nav data-menu-bawah aria-label="Menu bawah" class="fixed inset-x-0 bottom-0 z-20 border-t border-garis bg-putih pb-[env(safe-area-inset-bottom)] lg:hidden">
    <ul class="mx-auto grid max-w-xl grid-cols-4">
        @foreach ($items as [$label, $icon, $route, $active])
            <li>
                <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
                   class="flex min-h-18 flex-col items-center justify-center gap-1 border-t-2 border-transparent text-caption font-medium text-tinta-pudar aria-[current=page]:border-blau aria-[current=page]:font-semibold aria-[current=page]:text-blau">
                    <x-ui.icon :name="$icon" class="size-6" />{{ $label }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
