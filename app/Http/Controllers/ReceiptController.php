<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReceiptController extends Controller
{
    public function index(Request $request): View
    {
        $receipts = DB::table('receipts')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('issued_at')
            ->orderByDesc('id')
            ->get([
                'receipt_number',
                'issued_at',
                'donor_full_name',
                'donor_address',
                'recipient_legal_name',
                'recipient_address',
                'recipient_rsin',
            ]);

        return view('profile.receipts', ['receipts' => $receipts]);
    }
}
