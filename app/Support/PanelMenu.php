<?php

namespace App\Support;

use Filament\Navigation\NavigationItem;
use Illuminate\Support\HtmlString;

/**
 * The sidebar menu of both panels, shared by the Filament dashboards and the other pages.
 */
class PanelMenu
{
    /**
     * @return array<string, list<array{label: string, icon: string, route: string, active: string|list<string>}>>
     */
    public static function admin(): array
    {
        return [
            'Pesanan' => [
                ['label' => 'Pesanan masuk', 'icon' => 'scales', 'route' => 'admin.orders.incoming', 'active' => 'admin.orders.incoming'],
                ['label' => 'Transaksi', 'icon' => 'list', 'route' => 'admin.orders.index', 'active' => ['admin.orders.index', 'admin.orders.show']],
            ],
            'Keuangan' => [
                ['label' => 'Pembayaran', 'icon' => 'credit-card', 'route' => 'admin.payments.index', 'active' => 'admin.payments.*'],
                ['label' => 'Pengeluaran', 'icon' => 'wallet', 'route' => 'admin.expenses.index', 'active' => 'admin.expenses.*'],
                ['label' => 'Laporan', 'icon' => 'chart-bar', 'route' => 'admin.reports.index', 'active' => 'admin.reports.*'],
            ],
            'Pengguna' => [
                ['label' => 'Pelanggan', 'icon' => 'users', 'route' => 'admin.customers.index', 'active' => 'admin.customers.*'],
                ['label' => 'Karyawan', 'icon' => 'identification-badge', 'route' => 'admin.employees.index', 'active' => 'admin.employees.*'],
            ],
        ];
    }

    /**
     * @return array<string, list<array{label: string, icon: string, route: string, active: string|list<string>}>>
     */
    public static function customer(): array
    {
        return [
            'Cucian' => [
                ['label' => 'Buat pesanan', 'icon' => 'plus', 'route' => 'customer.orders.create', 'active' => 'customer.orders.create'],
                ['label' => 'Pesanan saya', 'icon' => 'receipt', 'route' => 'customer.orders.index', 'active' => 'customer.orders.*'],
            ],
            'Akun' => [
                ['label' => 'Alamat', 'icon' => 'map-pin', 'route' => 'customer.addresses.index', 'active' => 'customer.addresses.*'],
                ['label' => 'Profil', 'icon' => 'user', 'route' => 'profile.edit', 'active' => 'profile.*'],
            ],
        ];
    }

    /**
     * @param  array<string, list<array{label: string, icon: string, route: string, active: string|list<string>}>>  $groups
     * @return list<NavigationItem>
     */
    public static function toNavigationItems(array $groups): array
    {
        $items = [];

        foreach ($groups as $group => $links) {
            foreach ($links as $link) {
                $items[] = NavigationItem::make($link['label'])
                    ->group($group)
                    ->icon(self::icon($link['icon']))
                    ->url(fn (): string => route($link['route']))
                    ->sort(count($items) + 1);
            }
        }

        return $items;
    }

    public static function icon(string $name): HtmlString
    {
        return new HtmlString(str_replace('<svg ', '<svg aria-hidden="true" ', file_get_contents(resource_path("svg/{$name}.svg"))));
    }
}
