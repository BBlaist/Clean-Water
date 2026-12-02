@extends('layouts.clean-water-account')

@section('title', 'List of receipts')

@section('content')
    <section class="mx-auto w-full max-w-6xl px-4 py-4 sm:px-6" aria-labelledby="receipts-title">
        <h1 id="receipts-title" class="text-center text-2xl font-bold sm:text-3xl">
            List of receipts
        </h1>

        <ul class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
            @forelse ($receipts as $receipt)
                <li class="min-w-0 rounded-xl bg-water-navy p-5 text-base text-white sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-water-cyan">Donation amount</p>
                            <p class="mt-1 text-3xl font-bold leading-tight tabular-nums">
                                <span aria-hidden="true">—</span>
                                <span class="sr-only">Amount unavailable</span>
                            </p>

                            <h2 class="mt-2 break-words text-sm font-semibold text-water-light">
                                Receipt {{ $receipt->receipt_number }}
                            </h2>
                        </div>

                        <dl class="text-sm">
                            <dt class="text-xs font-semibold text-water-cyan">Issued on</dt>
                            <dd class="mt-1 tabular-nums">
                                {{ \Illuminate\Support\Carbon::parse($receipt->issued_at)->format('d/m/Y') }}
                            </dd>
                        </dl>
                    </div>

                    <dl class="mt-4 grid gap-4 border-t border-water-divider pt-4 text-sm leading-relaxed">
                        <div>
                            <dt class="text-xs font-semibold text-water-cyan">Donor</dt>
                            <dd class="mt-1 break-words">
                                <span class="block font-semibold">{{ $receipt->donor_full_name }}</span>
                                <span class="block whitespace-pre-line text-water-light">{{ $receipt->donor_address }}</span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-water-cyan">Recipient</dt>
                            <dd class="mt-1 break-words">
                                <span class="block font-semibold">{{ $receipt->recipient_legal_name }}</span>
                                <span class="block whitespace-pre-line text-water-light">{{ $receipt->recipient_address }}</span>

                                @if (filled($receipt->recipient_rsin))
                                    <span class="mt-1 block text-xs text-water-light">
                                        RSIN {{ $receipt->recipient_rsin }}
                                    </span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                    <a
                        href="{{ route('profile.receipts.download', ['receipt' => $receipt->id]) }}"
                        aria-label="Download receipt {{ $receipt->receipt_number }} as PDF"
                        class="mt-5 inline-flex items-center rounded-lg bg-water-cyan px-4 py-2 text-sm font-semibold
           text-water-ink hover:bg-water-light focus-visible:outline focus-visible:outline-2
           focus-visible:outline-offset-2 focus-visible:outline-water-cyan"
                    >
                        Download PDF
                    </a>
                </li>
            @empty
                <li class="col-span-full rounded-xl bg-water-navy p-6 text-center text-base text-white">
                    You have no receipts yet.
                </li>
            @endforelse
        </ul>
    </section>
@endsection
