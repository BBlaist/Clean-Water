<x-main-layout title="Year Overview">
    <main class="min-h-screen bg-white-blue">
        <header class="bg-home-hero flex min-h-80 flex-col items-center justify-center px-4 py-10 text-white sm:min-h-[400px] sm:px-6">
            <div class="w-full max-w-lg border-b-2 border-white pb-5 text-center">
                <h1 class="text-3xl font-normal leading-tight sm:text-5xl">
                    Your yearly recap
                </h1>
            </div>

            <div class="mt-3 grid w-full max-w-[23rem] grid-cols-2 gap-3 sm:gap-4">
                <a href="#your-impact"
                   class="flex min-h-12 items-center justify-center rounded-xl bg-primary-blue px-2 py-3 text-center text-primary transition hover:bg-[#2aaec6] sm:px-6 sm:py-4">
                    Your impact
                </a>
                <button type="button" id="open-recap-dialog"
                        class="flex min-h-12 items-center justify-center rounded-xl bg-primary-blue px-2 py-3 text-center text-primary transition hover:bg-[#2aaec6] sm:px-6 sm:py-4">
                    Open recap
                </button>
            </div>
        </header>

        <div class="mx-auto max-w-6xl space-y-8 px-4 py-8 sm:px-6 sm:py-12">

            {{-- Your impact --}}
            <section id="your-impact"
                     class="scroll-mt-6 rounded-2xl border border-[#D9E7EA] bg-white p-5 shadow-sm sm:p-8">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-[#053755] sm:text-2xl">
                        Your Impact
                    </h2>
                    <p class="mt-2 text-sm text-[#607783]">
                        Thank you for helping communities access clean water.
                    </p>
                </div>

                <div class="grid grid-cols-1 divide-y divide-[#D9E7EA] sm:grid-cols-3 sm:divide-x sm:divide-y-0">
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 py-4 sm:flex-col sm:items-start sm:px-5 sm:py-2 first:sm:pl-0">
                        <p class="text-sm font-medium text-[#607783]">Bottles collected</p>
                        <h3 class="max-w-full text-2xl font-bold tabular-nums [overflow-wrap:anywhere] text-[#053755] sm:text-3xl">
                            {{ number_format($totalBottles) }}
                        </h3>
                    </div>

                    <div
                        class="flex flex-wrap items-center justify-between gap-3 py-4 sm:flex-col sm:items-start sm:px-5 sm:py-2">
                        <p class="text-sm font-medium text-[#607783]">Plastic removed</p>
                        @if ($totalGrams > 10000)
                            <h3 class="max-w-full text-2xl font-bold tabular-nums [overflow-wrap:anywhere] text-[#053755] sm:text-3xl">
                                {{ number_format($totalGrams / 1000, 1) }}
                                <span class="text-base font-semibold">kg</span>
                            </h3>
                        @else
                            <h3 class="max-w-full text-2xl font-bold tabular-nums [overflow-wrap:anywhere] text-[#053755] sm:text-3xl">
                                {{ number_format($totalGrams) }}
                                <span class="text-base font-semibold">g</span>
                            </h3>
                        @endif
                    </div>

                    <div
                        class="flex flex-wrap items-center justify-between gap-3 py-4 sm:flex-col sm:items-start sm:px-5 sm:py-2 last:sm:pr-0">
                        <p class="text-sm font-medium text-[#607783]">Water protected</p>
                        <h3 class="max-w-full text-2xl font-bold tabular-nums [overflow-wrap:anywhere] text-[#053755] sm:text-3xl">
                            {{ number_format($totalLiters) }}
                            <span class="text-base font-semibold">L</span>
                        </h3>
                    </div>
                </div>
            </section>

            {{-- Your giving --}}
            <section class="rounded-2xl bg-[#053755] p-5 text-white shadow-sm sm:p-8">
                <div class="mb-6">
                    <h2 class="text-xl font-bold sm:text-2xl">Your giving</h2>
                    <p class="mt-2 text-sm text-white/75">A look at the support you gave this year.</p>
                </div>

                <div class="grid grid-cols-1 gap-3 min-[360px]:grid-cols-2 sm:gap-4 lg:grid-cols-4">
                    <div class="rounded-xl bg-white/10 p-4 sm:p-5">
                        <p class="text-xs font-medium text-white/75 sm:text-sm">Total donated</p>
                        <h3 class="mt-2 max-w-full text-2xl font-bold tabular-nums [overflow-wrap:anywhere] text-white md:text-3xl">
                            €{{ number_format($totalAmount, 2) }}
                        </h3>
                    </div>

                    <div class="rounded-xl bg-white/10 p-4 sm:p-5">
                        <p class="text-xs font-medium text-white/75 sm:text-sm">Donations</p>
                        <h3 class="mt-2 max-w-full text-2xl font-bold tabular-nums [overflow-wrap:anywhere] text-white md:text-3xl">
                            {{ number_format($donationCount) }}
                        </h3>
                    </div>

                    <div class="rounded-xl bg-white/10 p-4 sm:p-5">
                        <p class="text-xs font-medium text-white/75 sm:text-sm">One-time</p>
                        <h3 class="mt-2 max-w-full text-2xl font-bold tabular-nums [overflow-wrap:anywhere] text-white md:text-3xl">
                            {{ number_format($singleDonations) }}
                        </h3>
                    </div>

                    <div class="rounded-xl bg-white/10 p-4 sm:p-5">
                        <p class="text-xs font-medium text-white/75 sm:text-sm">Monthly</p>
                        <h3 class="mt-2 max-w-full text-2xl font-bold tabular-nums [overflow-wrap:anywhere] text-white md:text-3xl">
                            {{ number_format($monthlyDonations) }}
                        </h3>
                    </div>
                </div>
            </section>

            {{-- Month by month --}}
            <section class="space-y-5">
                <div>
                    <h2 class="text-xl font-bold text-[#053755] sm:text-2xl">Your year, month by month</h2>
                    <p class="mt-2 text-sm text-[#607783]">The projects you supported throughout the year.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                    @foreach ($months as $month)
                        <article class="rounded-2xl border border-[#D9E7EA] bg-white p-4 shadow-sm sm:p-5">
                            <header class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-[#E6EEF0] pb-3">
                                <h3 class="text-lg font-bold text-[#053755] sm:text-xl">
                                    {{ $month['name'] }}
                                </h3>
                                <span class="rounded-full bg-[#E3EBFF] px-3 py-1 text-xs font-semibold text-[#053755]">
                                    {{ $month['donations']->count() }}
                                    {{ \Illuminate\Support\Str::plural('donation', $month['donations']->count()) }}
                                </span>
                            </header>

                            <div class="space-y-3">
                                @forelse ($month['donations'] as $donation)
                                    <div class="flex items-center gap-3 rounded-xl bg-[#F5F9FA] p-3">
                                        <div class="h-14 w-16 shrink-0 overflow-hidden rounded-lg bg-[#D9E7EA]">
                                            <img src="{{ asset($donation->project->image_path) }}"
                                                 alt="{{ $donation->project->name }} project"
                                                 class="h-full w-full object-cover">
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h4 class="text-sm font-semibold [overflow-wrap:anywhere] text-[#053755]">
                                                {{ $donation->project->name }}
                                            </h4>

                                            <div
                                                class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs font-medium text-[#607783]">
                                                <span class="rounded-full bg-white px-2 py-1">
                                                    {{ $donation->subscription_id ? 'Monthly' : 'Single' }}
                                                </span>
                                                <span>
                                                    €{{ number_format($donation->amount_cents / 100, 2) }}
                                                </span>
                                                <span class="text-[#159DB4]">
                                                    {{ number_format(\App\Models\Donation::bottlesFor($donation->amount_cents)) }} bottles
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="rounded-xl bg-[#F5F9FA] px-3 py-4 text-sm text-[#607783]">
                                        No donations this month.
                                    </p>
                                @endforelse
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
    </main>

    @include('recap.recap-dialog')
</x-main-layout>
