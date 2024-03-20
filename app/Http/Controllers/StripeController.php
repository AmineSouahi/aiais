<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe;
use Illuminate\Support\Facades\Session;
use Stripe\Stripe as StripeStripe;

class StripeController extends Controller
{
    public function stripe()
    {
        return view('stripe');
    }

    public function stripePost(Request $request)
    {
        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        $amount = $request->input('amount') * 100; // Amount in cents
        $name = $request->input('name');

        // Create a charge with Stripe
        Stripe\Charge::create([
            'amount' => $amount,
            'currency' => "mad",
            'source' => $request->stripeToken,
            'description' => 'Donation from ' . $name,
        ]);

        Session::flash('success', 'Le paiement a été réussi');
        return back();
    }
}
