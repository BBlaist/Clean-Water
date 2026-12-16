<?php

namespace App\Http\Controllers;

use App\Mail\DonationReceipt;
use App\Models\Donation;
use App\Models\Subscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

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

        $totalCents = (int) $donations->sum('amount_cents');
        $totalBottles = Donation::bottlesFor($totalCents);

        // 12 maanden, elk met de donaties van die maand
        $months = collect(range(1, 12))->map(fn ($m) => [
            'name' => Carbon::create($year, $m, 1)->translatedFormat('F'),
            'donations' => $donations->filter(fn ($d) => $d->paid_at->month === $m)->values(),
        ]);

        // per project, voor de recap-slides
        $perProject = $donations->groupBy('project_id')
            ->map(function ($group) use ($totalCents) {
                $cents = (int) $group->sum('amount_cents');

                return [
                    'project' => $group->first()->project,
                    'bottles' => Donation::bottlesFor($cents),
                    'percent' => $totalCents > 0 ? (int) round($cents / $totalCents * 100) : 0,
                ];
            })
            ->sortByDesc('bottles')
            ->values();

        // alle donaties van alle gebruikers samen
        $communityCents = (int) Donation::paidInYear($year)->sum('amount_cents');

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

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'donation-frequency' => $user ? 'required|in:once,monthly' : 'required|in:once',
            'donation-amount' => 'required|numeric|decimal:0,2|min:1|max:'.Donation::MAX_AMOUNT_EUROS,
            'donation-project' => 'required|integer|exists:projects,id',
            'donation-name' => 'required|string|max:255',
            'donation-email' => 'required|email|max:255',
        ], [
            'donation-frequency.in' => 'Sign in for monthly donations or choose a one-time donation.',
            'donation-amount.min' => 'The minimum donation is €1.',
        ]);

        [$donation, $receiptId] = DB::transaction(function () use ($validated, $user): array {
            $subscription = $validated['donation-frequency'] === 'monthly'
                ? Subscription::create(['frequency' => '28'])
                : null;

            $donation = Donation::create([
                'user_id' => $user?->id,
                'name' => $validated['donation-name'],
                'email' => $validated['donation-email'],
                'project_id' => $validated['donation-project'],
                'subscription_id' => $subscription?->id,
                'amount_cents' => (int) round($validated['donation-amount'] * 100),
                'paid_at' => now(),
                'payment_reference' => 'DEMO-'.strtoupper(Str::random(16)),
            ])->load('project');

            // Guest confirmations use the checkout email. Never attach a guest to an account by email.
            if ($user === null) {
                return [$donation, null];
            }

            $details = $user->receiptDetails()->first();
            $complete = $details?->isComplete() ?? false;
            $donor = $complete ? $details->donorSnapshot() : [
                'donor_full_name' => '',
                'donor_address' => '',
            ];

            $id = DB::table('receipts')->insertGetId([
                'user_id' => $user->id,
                'donation_id' => $donation->id,
                'receipt_number' => 'CW-'.$donation->payment_reference,
                'issued_at' => $donation->paid_at,
                'amount_cents' => $donation->amount_cents,
                'project_name' => $donation->project->name,
                ...$donor,
                'recipient_legal_name' => config('receipts.recipient_name'),
                'recipient_address' => config('receipts.recipient_address'),
                'recipient_rsin' => config('receipts.recipient_rsin'),
            ]);

            return [$donation, $complete ? $id : null];
        });

        if ($user === null) {
            $request->session()->put('guest_donated_projects.'.$donation->project_id, true);
        }

        $response = back()->with('donation_success', true);

        // A mail failure must never prompt a second payment for a saved donation.
        try {
            $sent = Mail::to($donation->email)->send(new DonationReceipt($donation));
            if ($sent === null) {
                $response->with('donation_email_failed', true);
            } elseif (in_array(config('mail.default'), ['log', 'array'], true)) {
                $response->with('donation_email_preview', true);
            }
        } catch (Throwable $exception) {
            report($exception);
            $response->with('donation_email_failed', true);
        }

        return $receiptId === null ? $response : $response->with('donation_receipt_id', $receiptId);
    }
}
