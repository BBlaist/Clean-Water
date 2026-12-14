<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Support\Carbon;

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
        $perProject = $donations->groupBy('projects_id')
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
}
