<?php

namespace App\Http\Controllers;

use App\Models\UserReceiptDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use stdClass;

class ReceiptController extends Controller
{
    public function index(Request $request): View
    {
        $details = $request->user()->receiptDetails()->first();
        if (! $details?->isComplete()) {
            return view('profile.receipts', ['detailsComplete' => false]);
        }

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

        $query = $this->receiptsFor($request->user()->id);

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
            ->get()
            ->map(fn (stdClass $receipt) => $this->withDonorDetails($receipt, $details));

        return view('profile.receipts', [
            'detailsComplete' => true,
            'receipts' => $receipts,
            'date' => $date,
            'amount' => $amount,
            'filterErrors' => $filterErrors,
        ]);
    }

    public function download(Request $request, string $receipt): Response|RedirectResponse
    {
        $record = $this->receiptsFor($request->user()->id)
            ->where('id', $receipt)
            ->first();

        abort_if($record === null, 404);

        $details = $request->user()->receiptDetails()->first();
        if (! $details?->isComplete()) {
            return redirect()->route('profile.receipts');
        }

        return Pdf::loadView('profile.receipt-pdf', [
            'receipt' => $this->withDonorDetails($record, $details),
        ])
            ->setPaper('a4')
            ->setOption('isFontSubsettingEnabled', true)
            ->download('receipt-'.$record->id.'.pdf')
            ->header('Cache-Control', 'private, no-store');
    }

    private function withDonorDetails(stdClass $receipt, UserReceiptDetail $details): stdClass
    {
        // Older checkouts may have recorded no address before the profile was completed.
        if (blank($receipt->donor_address)) {
            return (object) array_replace((array) $receipt, $details->donorSnapshot());
        }

        return $receipt;
    }

    private function receiptsFor(int $userId): Builder
    {
        return DB::table('receipts')
            ->where('user_id', $userId)
            ->select([
                'id',
                'receipt_number',
                'issued_at',
                'amount_cents',
                'project_name',
                'donor_full_name',
                'donor_address',
                'recipient_legal_name',
                'recipient_address',
                'recipient_rsin',
            ]);
    }
}
