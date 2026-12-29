<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\WeighOrderRequest;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderWorkflow;
use App\Services\PaymentLedger;
use App\Support\Rupiah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    // Pesanan Masuk: pesanan yang menunggu dijemput dan ditimbang, jadwal terdekat lebih dulu
    public function incoming(): View
    {
        $orders = Order::with(['user', 'product'])
            ->where('status', OrderStatus::Pending->value)
            ->orderBy('pickup_date')
            ->oldest('id')
            ->paginate(10);

        $products = Product::where('is_active', true)
            ->orWhereIn('id', $orders->pluck('product_id')->filter())
            ->orderBy('price')
            ->get();

        return view('admin.orders.incoming', compact('orders', 'products'));
    }

    public function process(WeighOrderRequest $request, Order $order, OrderWorkflow $workflow): RedirectResponse
    {
        $order = $workflow->weigh($order, $request->lines(), $request->user());

        return redirect()
            ->route('admin.orders.incoming')
            ->with('status', "Pesanan {$order->order_numbers} ditimbang. Tagihan ".Rupiah::format($order->total_price).' sudah terlihat oleh pelanggan.');
    }

    // Daftar Transaksi: bisa dicari dengan nomor atau nama, dan difilter berdasarkan status
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $status = OrderStatus::tryFrom((string) $request->query('status'));

        $orders = Order::with(['user', 'product', 'orderDetails.products'])
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->whereLike('order_numbers', "%{$search}%")
                ->orWhereHas('user', fn ($users) => $users->whereLike('name', "%{$search}%"))))
            ->when($status, fn ($query) => $query->where('status', $status->value))
            ->latest()
            ->latest('id')
            ->paginate(15)
            ->appends(array_filter(['q' => $search, 'status' => $status?->value]));

        return view('admin.orders.index', compact('orders', 'search', 'status'));
    }

    public function show(Order $order): View
    {
        $order->load([
            'user',
            'product',
            'payments',
            'orderDetails.products',
            'order_status_histories' => fn ($query) => $query->with('changer')->orderBy('id'),
        ]);

        return view('admin.orders.show', compact('order'));
    }

    // Satu langkah maju. 'from' adalah status yang dilihat admin saat menekan tombol
    public function advance(Request $request, Order $order, OrderWorkflow $workflow): RedirectResponse
    {
        $validated = $request->validate(['from' => ['required', Rule::enum(OrderStatus::class)]]);

        $order = $workflow->advance($order, $validated['from'], $request->user());

        return back()->with('status', "{$order->order_numbers}: ".OrderStatus::from($order->status)->label().'.');
    }

    // Koreksi status dari halaman detail
    public function updateStatus(Request $request, Order $order, OrderWorkflow $workflow): RedirectResponse
    {
        $validated = $request->validate(['status' => ['required', Rule::enum(OrderStatus::class)]]);

        $workflow->correct($order, OrderStatus::from($validated['status']), $request->user());

        return back()->with('status', "Status pesanan {$order->order_numbers} diperbarui.");
    }

    public function rejectProof(Request $request, Order $order, PaymentLedger $ledger): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
            'proof' => ['required', 'string', 'max:255'],
        ]);

        $ledger->rejectProof($order, $validated['proof'], $validated['reason']);

        return back()->with('status', "Bukti {$order->order_numbers} ditolak. Pelanggan diminta mengirim bukti baru.");
    }

    public function updatePaymentStatus(Request $request, Order $order, PaymentLedger $ledger): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::enum(PaymentStatus::class)],
            'method' => ['nullable', 'required_if:payment_status,paid', 'in:cash,transfer'],
        ]);

        match (PaymentStatus::from($validated['payment_status'])) {
            PaymentStatus::Paid => $ledger->markPaid($order, $validated['method']),
            PaymentStatus::Unpaid => $ledger->markUnpaid($order),
            PaymentStatus::Refunded => $ledger->markRefunded($order),
        };

        return back()->with('status', "Pembayaran {$order->order_numbers} diperbarui.");
    }
}
