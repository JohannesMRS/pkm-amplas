<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Proofs that wait for a check, oldest first, followed by the received payments.
     */
    public function index(): View
    {
        $queue = Order::with(['user', 'payments'])->awaitingProofReview()->oldest()->get();
        $payments = Payment::with('orders.user')->whereNotNull('paid_at')->latest('paid_at')->latest('id')->paginate(15);

        return view('admin.payments.index', compact('queue', 'payments'));
    }
}
