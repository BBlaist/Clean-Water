<x-main-layout title="List of receipts">

    @php($filterInputClass = 'mt-1 block min-h-11 w-full min-w-0 rounded-lg border-slate-400 bg-white px-3 py-2 text-base focus:border-water-ink focus:ring-water-ink')

    <main class="bg-white-blue min-h-screen px-4 pb-16 pt-10 text-primary">
        <h1 class="text-center text-[1.375em] font-bold leading-[1.637]">List of receipts</h1>

        <form method="GET" action="{{ route('profile.receipts') }}" aria-label="Filter receipts"
              class="mx-auto mt-4 grid w-full max-w-[35.25em] gap-3 rounded-xl border border-water-divider/25
                     bg-white/70 p-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-start">
            <div class="min-w-0">
                <label for="receipt-date" class="block text-sm font-semibold">Date issued</label>
                <input id="receipt-date" name="date" type="date" value="{{ $date }}" class="{{ $filterInputClass }}"
                       @if ($filterErrors->has('date')) aria-invalid="true"
                       aria-describedby="receipt-date-error" @endif>
                @if ($filterErrors->has('date'))
                    <p id="receipt-date-error" class="mt-1 text-sm text-red-800">{{ $filterErrors->first('date') }}</p>
                @endif
            </div>

            <div class="min-w-0">
                <label for="receipt-amount" class="block text-sm font-semibold">Amount (€)</label>
                <input id="receipt-amount" name="amount" type="text" inputmode="decimal" placeholder="25,50"
                       value="{{ $amount }}" class="{{ $filterInputClass }}"
                       @if ($filterErrors->has('amount')) aria-invalid="true"
                       aria-describedby="receipt-amount-error" @endif>
                @if ($filterErrors->has('amount'))
                    <p id="receipt-amount-error"
                       class="mt-1 text-sm text-red-800">{{ $filterErrors->first('amount') }}</p>
                @endif
            </div>

            <div class="flex flex-wrap gap-2 sm:col-span-2 lg:col-span-1 lg:pt-6">
                <button type="submit"
                        class="min-h-11 rounded-lg bg-water-cyan px-4 text-sm font-semibold text-water-ink hover:bg-water-light
                               focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                    Apply filters
                </button>
                <a href="{{ route('profile.receipts') }}"
                   class="inline-flex min-h-11 items-center rounded-lg border border-water-ink px-4 text-sm font-semibold
                          hover:bg-water-light focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                    Clear
                </a>
            </div>
        </form>

        <ul aria-label="Receipts"
            class="mx-auto mt-6 grid w-full max-w-[35.25em] gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
            @forelse ($receipts as $receipt)
                <li class="flex min-w-0 flex-col rounded-xl bg-water-navy p-5 text-base text-white sm:p-6">
                    <p class="text-xs font-semibold text-water-cyan">Donation amount</p>
                    <p class="mt-1 break-words text-2xl font-bold leading-tight sm:text-3xl">
                        @if ($receipt->amount_cents !== null)
                            €{{ number_format($receipt->amount_cents / 100, 2, ',', '.') }}
                        @else
                            <span aria-hidden="true">—</span>
                            <span class="sr-only">Amount unavailable</span>
                        @endif
                    </p>

                    <h2 class="mt-3 break-words font-semibold">Receipt {{ $receipt->receipt_number }}</h2>
                    <p class="mt-1 text-sm text-water-light">
                        Issued on {{ \Illuminate\Support\Carbon::parse($receipt->issued_at)->format('d/m/Y') }}
                    </p>

                    <dl class="mt-4 grid gap-3 break-words border-t border-water-divider pt-4 text-sm">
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
                        <div class="mt-auto pt-5">
                            <a href="{{ route('profile.receipts.download', ['receipt' => $receipt->id]) }}"
                               class="inline-flex min-h-11 items-center rounded-lg bg-water-cyan px-4 py-2 text-sm font-semibold
                                      text-water-ink hover:bg-water-light focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                                Download PDF
                            </a>
                        </div>
                    @endif
                </li>
            @empty
                <li class="col-span-full rounded-xl bg-water-navy p-5 text-center text-base text-white">
                    {{ $date !== null || $amount !== null ? 'No receipts match your filters.' : 'You have no receipts yet.' }}
                </li>
            @endforelse
        </ul>
    </main>

</x-main-layout>
