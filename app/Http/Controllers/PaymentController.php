<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MidtransService;

class PaymentController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    public function createSnapToken(Request $request)
    {
        $order_id = 'ORDER-' . time(); // id unik
        $gross_amount = $request->amount;
        $name = $request->name;
        $email = $request->email;

        $snapToken = $this->midtransService->createTransaction($order_id, $gross_amount, $name, $email);

        return response()->json([
            'snap_token' => $snapToken,
            'order_id' => $order_id
        ]);
    }
}
