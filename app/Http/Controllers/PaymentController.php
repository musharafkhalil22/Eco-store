<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Charge;

class PaymentController extends Controller
{
    public function checkout()
    {
        return view('checkout');
    }

    public function processPayment(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $charge = Charge::create([
            'amount' => $request->amount * 100, // Stripe uses cents
            'currency' => 'usd',
            'source' => $request->stripeToken,
            'description' => 'Payment for order at Designer Choices',
        ]);

        return back()->with('success', 'Payment successful!');
    }
}
