<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;

class ReceiptController extends Controller
{
    public function index(Request $request): View
    {
        $validator = Validator::make($request->query(), [
            'date' => ['nullable', 'date_format:Y-m-d'],
            'amount' => ['nullable', 'regex:/\A[0-9]{1,8}(?:[.,][0-9]{1,2})?\z/'],
        ], [
            'date.date_format' => 'Choose a valid issue date.',
            'amount.regex' => 'Enter an amount like 25 or 25,50.',
        ]);

        $filterErrors = $validator->errors();
        $filters = $filterErrors->isEmpty() ? $validator->validated() : [];
        $date = $filters['date'] ?? null;
        $amount = $filters['amount'] ?? null;

        $query = DB::table('receipts')->where('user_id', $request->user()->id);

        if ($date !== null) {
            $query->whereDate('issued_at', $date);
        }

        if ($amount !== null) {
            [$euros, $cents] = array_pad(explode('.', str_replace(',', '.', $amount), 2), 2, '0');
            $amountCents = (int) $euros * 100 + (int) str_pad($cents, 2, '0');

            $query->where('amount_cents', $amountCents);
        }

        $receipts = $query
            ->orderByDesc('issued_at')
            ->orderByDesc('id')
            ->get([
                'id',
                'receipt_number',
                'issued_at',
                'amount_cents',
                'donor_full_name',
                'donor_address',
                'recipient_legal_name',
                'recipient_address',
                'recipient_rsin',
            ]);

        return view('profile.receipts', [
            'receipts' => $receipts,
            'date' => $date,
            'amount' => $amount,
            'filterErrors' => $filterErrors,
        ]);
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
