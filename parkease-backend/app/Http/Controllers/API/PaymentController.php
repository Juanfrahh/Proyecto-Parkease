<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaymentController extends Controller
{
    public function createPaymentIntent(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $paymentIntent = PaymentIntent::create([
            'amount' => 499, // 4.99€ en céntimos
            'currency' => 'eur',
            'metadata' => [
                'user_id' => $request->user()->id,
                'type' => 'premium_subscription'
            ]
        ]);

        return response()->json([
            'client_secret' => $paymentIntent->client_secret
        ]);
    }

    public function confirmPremium(Request $request)
    {
        $request->validate([
            'payment_intent_id' => 'required|string'
        ]);

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $paymentIntent = PaymentIntent::retrieve($request->payment_intent_id);

        if ($paymentIntent->status === 'succeeded') {
            $user = $request->user();
            $user->is_premium = true;
            $user->save();

            return response()->json([
                'success' => true,
                'user' => $user
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'El pago no se completó correctamente'
        ], 400);
    }

    public function cancelPremium(Request $request)
    {
        $user = $request->user();
        $user->is_premium = false;
        $user->save();

        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }
}