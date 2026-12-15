<?php

namespace App\Http\Controllers;

use App\Mail\DonationReceipt;
use App\Models\Donation;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Resend;

class DonationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "donation-frequency" => "required|in:once,monthly",
            "donation-amount" => "required|numeric",
            "donation-project" => "required|integer|exists:projects,id",
            "donation-name" => "required|string",
            "donation-email" => "required|email",
        ]);

        $amountCents = $validated['donation-amount'] * 100;

        /**
         * @var $donation
         */
        if($validated['donation-frequency'] === 'once') {
            //single donation
            $donation= Donation::create([
                'user_id' => auth()->id(),
                'project_id' => $validated['donation-project'],
                'amount_cents' => $amountCents,
                'name' => $validated['donation-name'],
                'email' => $validated['donation-email'],
            ]);

        } elseif($validated['donation-frequency'] === 'monthly') {
            //donation met subscription
            $subscription = new Subscription(['frequency' => '28']);
            $subscription->save();


            $donation = Donation::create([
                'user_id' => auth()->id(),
                'project_id' => $validated['donation-project'],
                'subscription_id' => $subscription->id,
                'amount_cents' => $amountCents,
                'name' => $validated['donation-name'],
                'email' => $validated['donation-email'],
            ]);
        }
        $donation->load(['user', 'project']);

        Mail::to($validated['donation-email'])->send(new DonationReceipt($donation));
//        $resend = Resend::client(config('services.provider.key'));
//
//        $resend->emails->send([
//            'from' => config('mail.from.address'),
//            'to' => $validated['donation-email'],
//            'subject' => 'Donation',
//            'html' => '<h2>THANKS A LOT FOR YOUR DONATION!</h2> <p>Cleaning the oceans together</p>'
//        ]);

        return back()->with('donation_success', true);
    }

    /**
     * Display the specified resource.
     */
    public function show(Donation $donation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Donation $donation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Donation $donation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Donation $donation)
    {
        //
    }
}
