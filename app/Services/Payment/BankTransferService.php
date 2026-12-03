<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Http\UploadedFile;

class BankTransferService
{
    public function submitProof(Order $order, string $referenceId, ?UploadedFile $proof = null, ?string $bankNote = null): void
    {
        $proofPath = $proof ? $proof->store('payment-proofs', 'public') : null;

        $payment = $order->latestPayment;
        $payload = array_filter([
            'submitted_reference' => $referenceId,
            'bank_note' => $bankNote,
            'submitted_at' => now()->toIso8601String(),
        ]);

        if ($payment) {
            $payment->update([
                'gateway' => 'bank_transfer',
                'reference_id' => $referenceId,
                'proof_image' => $proofPath ?: $payment->proof_image,
                'payload' => $payload,
                'status' => 'pending',
            ]);
        }
    }
}
