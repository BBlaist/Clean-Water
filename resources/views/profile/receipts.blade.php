@extends('layouts.clean-water-account')

@section('title', 'List of receipts')

@section('content')
    <h1 class="text-center text-[1.375em] font-bold leading-[1.637]">List of receipts</h1>

    <ul aria-label="Receipts"
        class="mx-auto mt-[.9375em] grid w-[calc(100%_-_2.5em)] max-w-[35.25em] grid-cols-2 gap-4
               min-[461px]:grid-cols-[repeat(3,7.75em)] min-[461px]:justify-between min-[461px]:gap-x-[1.25em]
               min-[461px]:gap-y-[2.75em] min-[561px]:w-[calc(100%_-_3em)]">
        @forelse ($receipts as $receipt)
            <li class="min-h-[9.3125em] min-w-0 break-words rounded-[.625em] bg-water-navy px-[.9375em] py-[.75em] text-white">
                <h2 class="border-b border-water-divider pb-[.24em] text-[1.5em] font-bold leading-[1.333]">
                    {{ $receipt->receipt_number }}
                </h2>

                <dl class="mt-[.4375em] [&>dt]:text-[.625em] [&>dt]:font-medium [&>dt]:leading-[1.4] [&>dt]:text-water-cyan
                           [&>dd]:mb-[.28em] [&>dd]:text-[.8125em] [&>dd]:leading-[1.4]">
                    <dt>Date issued</dt>
                    <dd>{{ \Illuminate\Support\Carbon::parse($receipt->issued_at)->format('d/m/Y') }}</dd>

                    <dt>Donor</dt>
                    <dd>{{ $receipt->donor_full_name }}</dd>

                    <dt>Donor address</dt>
                    <dd class="whitespace-pre-line">{{ $receipt->donor_address }}</dd>

                    <dt>Recipient</dt>
                    <dd>{{ $receipt->recipient_legal_name }}</dd>

                    <dt>Recipient address</dt>
                    <dd class="whitespace-pre-line">{{ $receipt->recipient_address }}</dd>

                    @if (filled($receipt->recipient_rsin))
                        <dt>Recipient RSIN</dt>
                        <dd>{{ $receipt->recipient_rsin }}</dd>
                    @endif
                </dl>
            </li>
        @empty
            <li class="col-span-full rounded-[.625em] bg-water-navy px-[.9375em] py-[.75em] text-center text-white">
                You have no receipts yet.
            </li>
        @endforelse
    </ul>
@endsection
