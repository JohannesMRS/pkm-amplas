<?php

namespace App\Filament\Customer\Pages;

use App\Models\Address;
use App\Models\Order;
use App\Support\PanelMenu;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Beranda';

    protected string $view = 'filament.customer.dashboard';

    public static function getNavigationIcon(): string|BackedEnum|Htmlable|null
    {
        return PanelMenu::icon('house');
    }

    public function getHeading(): string|Htmlable|null
    {
        return null;
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $userId = auth()->id();
        $active = Order::where('user_id', $userId)->whereIn('status', ['pending', 'proccessing', 'ready'])->latest()->latest('id')->get();
        $waitingForReview = fn (Builder $query) => $query->whereNotNull('proof')->whereNull('paid_at');
        $unpaid = Order::where('user_id', $userId)->where('payment_status', 'unpaid')->where('status', '!=', 'canceled')->where('total_price', '>', 0);

        return [
            'current' => $active->first(),
            'others' => $active->slice(1)->values(),
            'bills' => (clone $unpaid)->whereDoesntHave('payments', $waitingForReview)->oldest()->get(),
            'inReview' => (clone $unpaid)->whereHas('payments', $waitingForReview)->count(),
            'completedCount' => Order::where('user_id', $userId)->where('status', 'completed')->count(),
            'address' => Address::where('user_id', $userId)->orderByRaw('COALESCE(is_primary, false) DESC')->latest()->first(),
        ];
    }
}
