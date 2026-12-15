<?php

namespace App\Http\Controllers;

use App\Mail\DonationReceipt;
use App\Models\Donation;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Resend;

class DonationController extends Controller
{
    public function yearOverview()
    {
        $year = now()->year;

        // alle betaalde donaties van deze gebruiker dit jaar, met project erbij
        $donations = auth()->user()->donations()
            ->paidInYear($year)
            ->with('project')
            ->orderBy('paid_at')
            ->get();

        $totalCents = (int)$donations->sum('amount_cents');
        $totalBottles = Donation::bottlesFor($totalCents);

        // 12 maanden, elk met de donaties van die maand
        $months = collect(range(1, 12))->map(fn($m) => [
            'name' => Carbon::create($year, $m, 1)->translatedFormat('F'),
            'donations' => $donations->filter(fn($d) => $d->paid_at->month === $m)->values(),
        ]);

        // per project, voor de recap-slides
        $perProject = $donations->groupBy('project_id')
            ->map(function ($group) use ($totalCents) {
                $cents = (int)$group->sum('amount_cents');

                return [
                    'project' => $group->first()->project,
                    'bottles' => Donation::bottlesFor($cents),
                    'percent' => $totalCents > 0 ? (int)round($cents / $totalCents * 100) : 0,
                ];
            })
            ->sortByDesc('bottles')
            ->values();

        // alle donaties van alle gebruikers samen
        $communityCents = (int)Donation::paidInYear($year)->sum('amount_cents');

        return view('year-overview', [
            // pagina
            'totalAmount' => $totalCents / 100,
            'donationCount' => $donations->count(),
            'singleDonations' => $donations->whereNull('subscription_id')->count(),
            'monthlyDonations' => $donations->whereNotNull('subscription_id')->count(),
            'totalBottles' => $totalBottles,
            'totalGrams' => $totalBottles * Donation::GRAMS_PER_BOTTLE,
            'totalLiters' => $totalBottles * Donation::LITERS_PER_BOTTLE,
            'months' => $months,

            // recap-dialog
            'recapYear' => $year,
            'recapBottles' => $totalBottles,
            'topProject' => $perProject->first(),
            'recapProjects' => $perProject->take(3),
            'communityBottles' => Donation::bottlesFor($communityCents),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'donation-frequency' => 'required|in:once,monthly',
            'donation-amount' => 'required|numeric|min:1|max:' . Donation::MAX_AMOUNT_EUROS,
            'donation-project' => 'required|integer|exists:projects,id',
            'donation-name' => 'required|string',
            'donation-email' => 'required|email',
        ], [
            'donation-amount.min' => 'The minimum donation is €1.',
        ]
        );

        // velden die elke donatie nodig heeft
        $data = [
            'user_id' => auth()->id(),
            'project_id' => $validated['donation-project'],
            'amount_cents' => (int)round($validated['donation-amount'] * 100),
            'paid_at' => now(),
            'payment_reference' => 'DEMO-' . strtoupper(uniqid()),
            'name' => $validated['donation-name'],
            'email' => $validated['donation-email'],
        ];

        // maandelijks = donatie met een subscription
        if ($validated['donation-frequency'] === 'monthly') {
            $subscription = Subscription::create(['frequency' => '28']);
            $data['subscription_id'] = $subscription->id;
        }

        $donation = Donation::create($data)->load(['user', 'project']);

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
}
