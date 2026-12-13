@props([
    'totalAmount' => '—',
    'donationCount' => '—',
    'singleDonations' => '—',
    'monthlyDonations' => '—',
    'totalBottles' => '—',
    'totalGrams' => '—',
    'totalLiters' => '—',
    '$months' => []
])

<x-main-layout title="Year Overview">
    <main class="min-h-screen bg-[#E3E9FC]">
        <section
            class="bg-turtles relative flex min-h-64 items-center justify-center px-4 py-10 sm:min-h-80">
            <div
                class="rounded-xl border border-white/60 bg-white/75 px-6 py-5 text-center shadow-xl backdrop-blur-sm sm:px-8 sm:py-6">
                <h1 class="mb-4 text-3xl font-bold tracking-tight text-[#229DB0] sm:text-5xl">
                    You Made An Impact!
                </h1>

                <x-primary-button
                    id="open-recap-dialog"
                    class="!rounded-full !border-0 !bg-[#159DB4] !px-6 !py-2 !text-xs !font-bold !tracking-wide !text-white hover:!bg-[#087C93]">
                    Open Your Yearly Wrapped
                </x-primary-button>
            </div>
        </section>

        <div class="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6 sm:py-10">
            <section class="flex gap-14 rounded-2xl bg-[#149DB4] p-6 text-white shadow-lg sm:p-8">
                <div>
                    <h2 class="text-xl font-bold sm:text-2xl">
                        Your Impact
                    </h2>
                    <p class="mt-1 text-sm font-medium text-white/90">
                        Thank you for helping communities access clean water.
                    </p>
                </div>
                <div class="flex flex-1 justify-evenly">
                    <div class="flex items-center gap-1">
                        <h3 class="text-2xl font-bold sm:text-3xl">{{ $totalBottles }}</h3>
                        <p class="text-xs font-medium sm:text-sm">Bottles</p>
                    </div>
                    <div class="flex items-center gap-1">
                        @if($totalGrams > 10000)
                            <h3 class="text-2xl font-bold sm:text-3xl">
                                {{ $totalGrams / 1000 }}
                            </h3>
                            <p class="text-xs font-medium sm:text-sm">Kg's</p>
                        @else
                            <h3 class="text-2xl font-bold sm:text-3xl">
                                {{ $totalGrams }}
                            </h3>
                            <p class="text-xs font-medium sm:text-sm">Grams</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-1">
                        <h3 class="text-2xl font-bold sm:text-3xl">{{ $totalLiters }}</h3>
                        <p class="text-xs font-medium sm:text-sm">Liters</p>
                    </div>
                </div>
            </section>

            <section
                class="grid grid-cols-2 gap-5 rounded-2xl bg-[#041631] p-6 text-center text-white shadow-lg sm:gap-6 sm:p-8 md:grid-cols-4">
                <div class="flex flex-col justify-center gap-1">
                    <h3 class="text-2xl font-bold sm:text-3xl">€ {{ $totalAmount }}</h3>
                    <p class="text-xs font-medium sm:text-sm">Donated</p>
                </div>

                <div class="flex flex-col justify-center gap-1">
                    <h3 class="text-2xl font-bold sm:text-3xl">{{ $donationCount }}</h3>
                    <p class="text-xs font-medium sm:text-sm">Donations</p>
                </div>

                <div class="flex flex-col justify-center gap-1">
                    <h3 class="text-2xl font-bold sm:text-3xl">{{ $singleDonations }}</h3>
                    <p class="text-xs font-medium sm:text-sm">Single donations</p>
                </div>

                <div class="flex flex-col justify-center gap-1">
                    <h3 class="text-2xl font-bold sm:text-3xl">{{ $monthlyDonations }}</h3>
                    <p class="text-xs font-medium sm:text-sm">Monthly donations</p>
                </div>
            </section>

            <section class="py-2">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 sm:gap-6">
                    @foreach($months as $month)
                        <article class="min-h-40 rounded-xl bg-[#04354B] p-5 text-white shadow-md sm:min-h-48 sm:p-6">
                            <header class="mb-5 text-center">
                                <h3 class="text-lg font-bold sm:text-xl">
                                    {{ $month['name'] }}
                                </h3>
                            </header>

                            <div class="space-y-4">
                                @foreach($month['donations'] as $donation)
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-14 shrink-0 rounded-md bg-white/80 sm:h-12 sm:w-16">
                                        </div>

                                        <div class="flex-1">
                                            <h4 class="text-sm font-semibold">
                                            </h4>

                                            <p class="mt-1 text-xs font-medium">
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="text-center">
            </section>
        </div>
    </main>

    @include('recap.recap-dialog')
</x-main-layout>
