<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentProofController extends Controller
{
    /**
     * Shows the newest transfer proof to the owner of the order or an admin.
     */
    public function __invoke(Request $request, Order $order): StreamedResponse
    {
        $user = $request->user();
        abort_unless($user->id === $order->user_id || ($user->role === 'admin' && $user->is_active), 403);

        $proof = $order->payments()->whereNotNull('proof')->latest('id')->value('proof');
        $disk = $proof ? Payment::proofDisk($proof) : null;
        abort_unless($disk, 404);

        return Storage::disk($disk)->response($proof, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
