<x-main-layout title="List of receipts">

    @php($filterInputClass = 'mt-2 block min-h-12 w-full min-w-0 rounded-lg border-slate-400 bg-white px-4 py-2 text-base focus:border-water-ink focus:ring-water-ink')

    <main class="min-h-screen bg-[#D4E1FF] px-4 pb-16 pt-8 text-primary sm:px-6 sm:pt-10 lg:px-8">
        <header class="mx-auto grid max-w-6xl items-center gap-3 sm:grid-cols-[1fr_auto_1fr]">
            @include('profile.partials.back-to-account')
            <h1 class="text-center text-3xl font-bold leading-tight sm:text-4xl">List of receipts</h1>
        </header>

        @if (! $detailsComplete)
            <section aria-labelledby="complete-receipt-details"
                     class="mx-auto mt-6 w-full max-w-6xl rounded-xl bg-water-navy p-6 text-white sm:p-8">
                <h2 id="complete-receipt-details" class="text-xl font-semibold text-water-cyan sm:text-2xl">
                    Complete your receipt details
                </h2>
                <p class="mt-3 max-w-2xl text-base leading-relaxed sm:text-lg">
                    To view and download your receipts, fill in all five fields under
                    <strong>Profile settings → Receipt details</strong>.
                </p>
                <p class="mt-2 max-w-2xl text-base leading-relaxed text-water-light">
                    Enter your full legal name, street address, postal code, city and two-letter country code.
                    Once you save these details, your receipts will appear here.
                </p>
                <a href="{{ route('profile.settings', ['from' => 'receipts']) }}#receipt-details"
                   class="mt-5 inline-flex min-h-12 items-center justify-center rounded-lg bg-water-cyan px-5 py-2
                          font-semibold text-water-ink hover:bg-water-light focus-visible:outline focus-visible:outline-2
                          focus-visible:outline-offset-4 focus-visible:outline-white">
                    Fill in receipt details
                </a>
            </section>
        @else
            @if (session('status') === 'receipt-details-updated')
                <p role="status" class="mx-auto mt-5 max-w-6xl font-semibold">Receipt details saved.</p>
            @endif
            <form method="GET" action="{{ route('profile.receipts') }}" aria-label="Filter receipts"
                  class="mx-auto mt-6 grid w-full max-w-6xl gap-4 rounded-xl border border-water-divider/25
                         bg-white/70 p-4 sm:grid-cols-2 sm:p-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-start">
                <div class="min-w-0">
                    <label for="receipt-date" class="block text-base font-semibold leading-6">Date issued</label>
                    <input id="receipt-date" name="date" type="date" value="{{ $date }}" class="{{ $filterInputClass }}"
                           @if ($filterErrors->has('date')) aria-invalid="true"
                           aria-describedby="receipt-date-error" @endif>
                    @if ($filterErrors->has('date'))
                        <p id="receipt-date-error" class="mt-2 text-sm text-red-800 sm:text-base">{{ $filterErrors->first('date') }}</p>
                    @endif
                </div>

                <div class="min-w-0">
                    <label for="receipt-amount" class="block text-base font-semibold leading-6">Amount (€)</label>
                    <input id="receipt-amount" name="amount" type="text" inputmode="decimal" placeholder="25,50"
                           value="{{ $amount }}" class="{{ $filterInputClass }}"
                           @if ($filterErrors->has('amount')) aria-invalid="true"
                           aria-describedby="receipt-amount-error" @endif>
                    @if ($filterErrors->has('amount'))
                        <p id="receipt-amount-error"
                           class="mt-2 text-sm text-red-800 sm:text-base">{{ $filterErrors->first('amount') }}</p>
                    @endif
                </div>

                <div class="flex flex-wrap gap-3 sm:col-span-2 lg:col-span-1 lg:pt-8">
                    <button type="submit"
                            class="min-h-12 rounded-lg bg-water-cyan px-5 py-2 text-base font-semibold text-water-ink hover:bg-water-light
                                   focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                        Apply filters
                    </button>
                    <a href="{{ route('profile.receipts') }}"
                       class="inline-flex min-h-12 items-center rounded-lg border border-water-ink px-5 py-2 text-base font-semibold
                              hover:bg-water-light focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                        Clear
                    </a>
                </div>
            </form>

            <ul aria-label="Receipts"
                class="mx-auto mt-6 grid w-full max-w-6xl gap-5 md:grid-cols-2 xl:grid-cols-3 xl:gap-6">
                @forelse ($receipts as $receipt)
                    <li class="flex min-w-0 flex-col rounded-xl bg-water-navy p-5 text-white sm:p-6 xl:p-7">
                        <p class="text-sm font-semibold text-water-cyan sm:text-base">
                            {{ str_starts_with($receipt->receipt_number, 'CW-DEMO-') ? 'Demo donation amount' : 'Donation amount' }}
                        </p>
                        <p class="mt-1 break-words text-3xl font-bold leading-tight sm:text-4xl">
                            @if ($receipt->amount_cents !== null)
                                €{{ number_format($receipt->amount_cents / 100, 2, ',', '.') }}
                            @else
                                <span aria-hidden="true">—</span>
                                <span class="sr-only">Amount unavailable</span>
                            @endif
                        </p>

                        @if (filled($receipt->project_name))
                            <p class="mt-2 break-words text-lg font-semibold">{{ $receipt->project_name }}</p>
                        @endif
                        <h2 class="mt-4 break-words text-lg font-semibold leading-snug sm:text-xl">Receipt {{ $receipt->receipt_number }}</h2>
                        <p class="mt-2 text-base text-water-light sm:text-lg">
                            Issued on {{ \Illuminate\Support\Carbon::parse($receipt->issued_at)->format('d/m/Y') }}
                        </p>

                        <dl class="mt-5 grid grid-cols-1 gap-4 [overflow-wrap:anywhere] border-t border-water-divider pt-5 text-base leading-relaxed sm:text-lg">
                            <div>
                                <dt class="font-semibold text-water-cyan">Donor</dt>
                                <dd class="mt-1">{{ $receipt->donor_full_name }}</dd>
                                <dd class="whitespace-pre-line text-water-light">{{ $receipt->donor_address }}</dd>
                            </div>

                            <div>
                                <dt class="font-semibold text-water-cyan">Recipient</dt>
                                <dd class="mt-1">{{ $receipt->recipient_legal_name }}</dd>
                                <dd class="whitespace-pre-line text-water-light">{{ $receipt->recipient_address }}</dd>
                            </div>

                            @if (filled($receipt->recipient_rsin))
                                <div>
                                    <dt class="font-semibold text-water-cyan">Recipient RSIN</dt>
                                    <dd class="mt-1">{{ $receipt->recipient_rsin }}</dd>
                                </div>
                            @endif
                        </dl>

                        @if (\Illuminate\Support\Facades\Route::has('profile.receipts.download'))
                            <div class="mt-auto pt-6">
                                <a href="{{ route('profile.receipts.download', ['receipt' => $receipt->id]) }}"
                                   class="inline-flex min-h-12 items-center justify-center whitespace-nowrap rounded-lg bg-water-cyan px-5 py-2 text-base font-semibold
                                          text-water-ink hover:bg-water-light focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                                    Download PDF
                                </a>
                            </div>
                        @endif
                    </li>
                @empty
                    <li class="col-span-full rounded-xl bg-water-navy p-6 text-center text-base text-white sm:text-lg">
                        {{ $date !== null || $amount !== null ? 'No receipts match your filters.' : 'You have no receipts yet.' }}
                    </li>
                @endforelse
            </ul>
        @endif
    </main>

</x-main-layout>
