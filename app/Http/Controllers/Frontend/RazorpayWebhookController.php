<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class RazorpayWebhookController extends Controller
{
    public function handle(Request $request, PaymentService $payments)
    {
        $status = $payments->handleWebhook(
            $request->getContent(),
            $request->header('X-Razorpay-Signature')
        );

        return response()->json(['ok' => $status === 200], $status);
    }
}
