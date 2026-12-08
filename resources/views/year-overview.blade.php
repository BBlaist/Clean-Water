<x-main-layout title="Year Overview">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <main class="min-h-screen bg-[#E3E9FC]">

        <!-- Hero Section -->
        <section class="relative flex min-h-80 items-center justify-center bg-[#04354B] bg-cover bg-center">

            <div class="rounded-xl bg-white/70 px-8 py-6 text-center backdrop-blur-sm">
                <h1 class="mb-4 text-3xl font-bold text-[#229DB0] md:text-5xl">
                    You Made An Impact!
                </h1>

                <x-primary-button id="open-recap-dialog">
                    Open Your Yearly Wrapped
                </x-primary-button>
            </div>

        </section>

        <!-- Yearly Recap Content -->
        <div class="mx-auto max-w-6xl space-y-6 px-6 py-10">

            <!-- Impact Overview -->
            <section
                class="flex flex-col items-center justify-between gap-6 rounded-2xl bg-gradient-to-br from-[#149DB4] via-[#103C60] to-[#04132D] p-8 text-white md:flex-row">

                <div class="text-center md:text-left">
                    <h2 class="text-2xl font-bold">
                        Your Impact
                    </h2>

                    <p class="mt-1 text-sm font-medium"></p>
                </div>

                <div class="grid flex-1 grid-cols-3 gap-4 text-center">
                    <div>
                        <h3 class="text-xl font-bold"></h3>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold"></h3>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold"></h3>
                    </div>
                </div>

            </section>

            <!-- Donation Statistics -->
            <section class="grid grid-cols-2 gap-6 rounded-2xl bg-[#041631] p-8 text-center text-white md:grid-cols-4">

                <div>
                    <h3 class="text-2xl font-bold"></h3>
                    <p class="text-sm font-medium">{{ $donationCount }} Donations</p>
                </div>

                <div>
                    <h3 class="text-2xl font-bold"></h3>
                    <p class="text-sm font-medium">€{{ $totalAmount }} Donated!</p>
                </div>

                <div>
                    <h3 class="text-2xl font-bold"></h3>
                    <p class="text-sm font-medium">Single donations</p>
                </div>

                <div>
                    <h3 class="text-2xl font-bold"></h3>
                    <p class="text-sm font-medium">Monthly donations</p>
                </div>

            </section>

            <!-- Monthly Overview -->
            <section class="py-4">

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    {{--                @foreach($donationsByMonth as $month => $donations)--}}

                    <article class="min-h-48 rounded-xl bg-[#04354B] p-6 text-white">

                        <!-- Month Header -->
                        <header class="mb-5 text-center">
                            <h3 class="text-xl font-bold">
                                {{--                                {{ $month }}--}}
                            </h3>
                        </header>

                        <!-- Monthly Donations -->
                        <div class="space-y-4">

                            {{--                            @foreach($donations as $donation)--}}

                            <div class="flex items-center gap-4">

                                <!-- Project Image -->
                                <div class="h-12 w-16 shrink-0 rounded-md bg-gray-300">
                                </div>

                                <!-- Donation Details -->
                                <div class="flex-1">
                                    <h4 class="text-sm font-semibold underline">
                                    </h4>

                                    <p class="mt-1 text-xs font-medium">
                                    </p>
                                </div>

                            </div>

                            {{--                            @endforeach--}}

                        </div>

                    </article>

                    {{--                @endforeach--}}

                </div>

            </section>

            <!-- Previous Years -->
            <section class="text-center">
                <!-- Year selection -->
            </section>

        </div>

    </main>

    @include('recap.recap-dialog')
</x-main-layout>
