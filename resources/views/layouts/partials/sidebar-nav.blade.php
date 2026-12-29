{{-- Menu samping untuk halaman di luar Filament. Isinya sama dengan panel: App\Support\PanelMenu. --}}
<nav aria-label="Menu utama" class="di-atas-blau grow overflow-y-auto pb-6 pl-4 text-bilas">
    @foreach (['' => [['label' => $home['label'], 'icon' => 'house', 'route' => $home['route'], 'active' => $home['route']]]] + $groups as $group => $items)
        <div class="mt-6 first:mt-2">
            @if ($group)
                <p class="px-3 pb-1 text-caption text-bilas">{{ $group }}</p>
            @endif
            @foreach ($items as $item)
                <a href="{{ route($item['route']) }}" @if (request()->routeIs($item['active']) && ! ($item['route'] === 'customer.orders.index' && request()->routeIs('customer.orders.create'))) aria-current="page" @endif class="menu-samping">
                    <x-ui.icon :name="$item['icon']" />{{ $item['label'] }}
                </a>
            @endforeach
        </div>
    @endforeach
</nav>
