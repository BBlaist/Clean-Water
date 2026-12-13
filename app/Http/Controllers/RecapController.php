<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;

class RecapController extends Controller
{
    private function showDonations($donations) {
        $donationsByMonth = $donations->groupBy(
            fn (Donation $donation) => $donation->created_at->month
        );

        return collect(range(12, 1))->map(fn (int $number) => [
            'name' => \Carbon\Carbon::create()->month($number)->translatedFormat('F'),
            'donations' => $donationsByMonth->get($number, collect()),
        ]);
    }

    public function index() {
        $donations = Donation::with(['project', 'subscription'])
            ->where('user_id', auth()->id())
            ->get();

        $donationCount = $donations->count();
        $totalAmount = 0;
        foreach($donations as $donation) {
            $totalAmount += $donation->amount_cents / 100;
        };
        $singleDonations = $donations->where('subscription_id', null)->count();
        $monthlyDonations = $donations->where('subscription_id')->count();

//      • Impact per euro. Elke gedoneerde euro staat gelijk aan ongeveer 533,3 gram (0,53 kg) opgeruimd plastic afval.
//      • Flessen per euro. Dit komt neer op afgerond 53,3 plastic flessen per euro. want 10g per fles.
        $totalGrams = round($totalAmount * 533.3);
        $totalBottles = round($totalGrams / 10);
        $totalLiters = round($totalBottles * 0.5);

        $months = $this->showDonations($donations);

        return view('year-overview', compact('donationCount', 'totalAmount', 'singleDonations', 'monthlyDonations', 'totalBottles', 'totalGrams', 'totalLiters', 'months'));
    }

}
