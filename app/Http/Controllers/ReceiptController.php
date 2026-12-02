<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReceiptController extends Controller
{
    public function index(Request $request): View
    {
        $receipts = $this->receiptsFor($request->user()->id)
            ->orderByDesc('issued_at')
            ->orderByDesc('id')
            ->get();

        return view('profile.receipts', ['receipts' => $receipts]);
    }

    public function download(Request $request, string $receipt): Response
    {
        $record = $this->receiptsFor($request->user()->id)
            ->where('id', $receipt)
            ->first();

        abort_if($record === null, 404);

        return Pdf::loadView('profile.receipt-pdf', ['receipt' => $record])
            ->setPaper('a4')
            ->setOption('isFontSubsettingEnabled', true)
            ->download('receipt-'.$record->id.'.pdf')
            ->header('Cache-Control', 'private, no-store');
    }

    private function receiptsFor(int $userId): Builder
    {
        return DB::table('receipts')
            ->where('user_id', $userId)
            ->select([
                'id',
                'receipt_number',
                'issued_at',
                'donor_full_name',
                'donor_address',
                'recipient_legal_name',
                'recipient_address',
                'recipient_rsin',
            ]);
    }
}
