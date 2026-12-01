@extends('layouts.clean-water-account')

@section('title', 'Account')

@section('content')
    <h1 class="text-center text-[1.5em] font-bold leading-[1.5]">Account</h1>

    <section class="mx-auto mt-[1.625em] w-[calc(100%_-_2.5em)] max-w-[35.25em] min-[561px]:w-[calc(100%_-_3em)]" aria-labelledby="subscriptions-title">
        <div class="mb-[.625em] flex min-h-[1.875em] items-center justify-between gap-4">
            <h2 id="subscriptions-title" class="text-[1.125em] font-semibold leading-[1.4]">Subscription donations</h2>
            <a href="{{ route('profile.receipts') }}"
                class="inline-flex min-h-[2.65em] min-w-[9.6em] shrink-0 items-center justify-center rounded-[.85em]
                       border border-water-ink px-[1.25em] py-[.3em] text-center text-[.6875em] font-semibold leading-tight
                       hover:bg-[#d3def3] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                View receipts
            </a>
        </div>

        <div class="min-h-[9.875em] rounded-[.625em] bg-water-navy px-[1.5em] pt-[1.625em] pb-[1.375em] text-white">
            <h3 class="text-[1.3125em] font-semibold leading-[1.467]">No active subscription donations</h3>
            <p class="mt-[.65em] text-[.8125em] leading-[1.5]">Start a monthly donation to see it here.</p>
            <button type="button" disabled
                class="mt-[1.7em] inline-flex min-h-[2.82em] items-center justify-center rounded-[.85em]
                       border border-transparent bg-water-cyan px-[1.125em] py-[.3em] text-[.6875em] font-semibold leading-tight text-water-ink">
                View donation plans
            </button>
        </div>

        @if (session('status') === 'profile-updated')
            <p class="mt-[.75em] text-[.8125em]" role="status">Profile saved.</p>
        @elseif (session('status') === 'receipt-details-updated')
            <p class="mt-[.75em] text-[.8125em]" role="status">Receipt details saved.</p>
        @endif
    </section>
@endsection
