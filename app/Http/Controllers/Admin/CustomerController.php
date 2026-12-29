<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PersonRequest;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q'));

        $customers = User::where('role', 'customer')
            ->search($search)
            ->withCount('orders')
            ->withSum(['orders' => $this->countsAsSpending(...)], 'total_price')
            ->latest()
            ->latest('id')
            ->paginate(15)
            ->appends(array_filter(['q' => $search]));

        return view('admin.customers.index', compact('customers', 'search'));
    }

    // Detail pelanggan + riwayat pesanannya
    public function show(User $customer): View
    {
        $this->ensureIsCustomer($customer);

        $orders = Order::where('user_id', $customer->id)->latest()->latest('id')->paginate(10);
        $totalSpent = (float) $customer->orders()->where($this->countsAsSpending(...))->sum('total_price');

        return view('admin.customers.show', compact('customer', 'orders', 'totalSpent'));
    }

    public function edit(User $customer): View
    {
        $this->ensureIsCustomer($customer);

        return view('admin.customers.edit', compact('customer'));
    }

    public function update(PersonRequest $request, User $customer): RedirectResponse
    {
        $this->ensureIsCustomer($customer);

        $customer->update($request->validated());

        return redirect()
            ->route('admin.customers.show', $customer)
            ->with('status', "Data {$customer->name} berhasil diperbarui.");
    }

    // Nonaktifkan / aktifkan kembali akun pelanggan (bukan hapus permanen)
    public function toggleActive(User $customer): RedirectResponse
    {
        $this->ensureIsCustomer($customer);

        $customer->update(['is_active' => ! $customer->is_active]);

        return back()->with('status', $customer->is_active
            ? "Akun {$customer->name} diaktifkan kembali."
            : "Akun {$customer->name} dinonaktifkan. Pelanggan tidak bisa login sampai diaktifkan lagi.");
    }

    /**
     * Canceled and refunded orders brought in no money.
     *
     * @param  Builder<Order>  $query
     */
    private function countsAsSpending(Builder $query): void
    {
        $query->where('status', '!=', 'canceled')->where('payment_status', '!=', 'refunded');
    }

    private function ensureIsCustomer(User $customer): void
    {
        abort_unless($customer->role === 'customer', 404);
    }
}
