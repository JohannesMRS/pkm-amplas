<?php

namespace App\Filament\Admin\Pages;

use App\Models\Expense;
use App\Models\Order;
use App\Models\Payment;
use App\Support\PanelMenu;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dashboard';

    protected string $view = 'filament.admin.dashboard';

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
        $statusCounts = Order::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return [
            'pickups' => Order::with('user')->where('status', 'pending')->whereDate('pickup_date', today())->oldest()->get(),
            'deliveries' => Order::with('user')->whereIn('status', ['proccessing', 'ready'])->whereDate('delivery_date', today())->oldest()->get(),
            'late' => $this->lateOrders(),
            'proofCount' => $this->ordersWithUnconfirmedProof(),
            'pendingCount' => (int) ($statusCounts['pending'] ?? 0),
            'processingCount' => (int) ($statusCounts['proccessing'] ?? 0),
            'readyCount' => (int) ($statusCounts['ready'] ?? 0),
            'revenue' => $this->revenueOfTheLastSevenDays(),
            'expensesToday' => (float) Expense::whereDate('created_at', today())->sum('amount'),
        ];
    }

    /**
     * Orders past their pickup or delivery date, longest overdue first.
     *
     * @return Collection<int, Order>
     */
    private function lateOrders(): Collection
    {
        return Order::with('user')
            ->where(fn (Builder $query) => $query->where('status', 'pending')->whereDate('pickup_date', '<', today()))
            ->orWhere(fn (Builder $query) => $query->whereIn('status', ['proccessing', 'ready'])->whereDate('delivery_date', '<', today()))
            ->get()
            ->each(function (Order $order): void {
                $dueDate = $order->status === 'pending' ? $order->pickup_date : $order->delivery_date;
                $order->days_late = (int) today()->parse($dueDate)->diffInDays(today());
            })
            ->sortByDesc('days_late')
            ->values();
    }

    private function ordersWithUnconfirmedProof(): int
    {
        return Order::where('payment_status', 'unpaid')
            ->where('status', '!=', 'canceled')
            ->whereHas('payments', fn (Builder $query) => $query->whereNotNull('proof')->whereNull('paid_at'))
            ->count();
    }

    /**
     * @return Collection<int, array{day: string, date: string, amount: float}>
     */
    private function revenueOfTheLastSevenDays(): Collection
    {
        $payments = Payment::where('paid_at', '>=', today()->subDays(6))->where('paid_at', '<', today()->addDay())->get(['amount', 'paid_at'])
            ->groupBy(fn (Payment $payment): string => substr((string) $payment->paid_at, 0, 10));

        return collect(range(6, 0))->map(function (int $daysAgo) use ($payments): array {
            $date = today()->subDays($daysAgo);

            return [
                'day' => $daysAgo === 0 ? 'Hari ini' : $date->translatedFormat('D'),
                'date' => $date->translatedFormat('j F'),
                'amount' => (float) $payments->get($date->toDateString(), collect())->sum('amount'),
            ];
        });
    }
}
