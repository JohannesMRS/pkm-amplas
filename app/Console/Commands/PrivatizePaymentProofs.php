<?php

namespace App\Console\Commands;

use App\Models\Payment;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

#[Signature('payments:privatize-proofs')]
#[Description('Memindahkan bukti transfer lama dari penyimpanan publik ke privat. Aman dijalankan berulang.')]
class PrivatizePaymentProofs extends Command
{
    public function handle(): int
    {
        $public = Storage::disk('public');
        $private = Storage::disk('local');
        $moved = 0;
        $failed = 0;

        foreach (Payment::whereNotNull('proof')->pluck('proof') as $proof) {
            if (! $public->exists($proof)) {
                continue;
            }

            if (! $private->exists($proof)) {
                $private->writeStream($proof, $public->readStream($proof));
            }

            // Salinan publik baru dihapus setelah salinan privat terbukti utuh
            if ($private->exists($proof) && $private->size($proof) === $public->size($proof) && $public->delete($proof)) {
                $moved++;
            } else {
                $failed++;
                $this->error("Gagal memindahkan {$proof}.");
            }
        }

        $this->info("{$moved} bukti dipindahkan, {$failed} gagal.");

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
