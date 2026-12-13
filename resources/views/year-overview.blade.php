<x-main-layout title="Year Overview">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <header class="bg-home-hero min-h-[400px] flex flex-col items-center justify-center px-6 text-white">
        <div class="w-full max-w-lg border-b-2 border-white pb-5 text-center">
            <h1 class="text-5xl font-normal leading-tight">
                You made an impact!
            </h1>
        </div>

        <div class="mt-3 flex items-center gap-4">
            <button type="button" id="open-recap-dialog"
                    class="bg-primary-blue text-primary hover:bg-[#2aaec6] rounded-xl px-8 py-4 text-center transition">
                Open your yearly wrapped
            </button>
        </div>
    </header>

    <main>

        <!-- Donation Statistics (light) -->
        <section class="bg-white-blue py-10">
            <dl class="mx-auto grid max-w-5xl grid-cols-2 gap-6 px-6 md:grid-cols-4">

                <div class="flex flex-col items-center gap-2 rounded-2xl bg-white/60 p-6 text-center">
                    <dt class="text-5xl font-extrabold tracking-tight text-primary">{{ $donationCount }}</dt>
                    <dd class="text-base leading-snug text-primary">Donations</dd>
                </div>

                <div class="flex flex-col items-center gap-2 rounded-2xl bg-white/60 p-6 text-center">
                    <dt class="text-5xl font-extrabold tracking-tight text-primary">€{{ $totalAmount }}</dt>
                    <dd class="text-base leading-snug text-primary">Donated!</dd>
                </div>

                <div class="flex flex-col items-center gap-2 rounded-2xl bg-white/60 p-6 text-center">
                    <dt class="text-5xl font-extrabold tracking-tight text-primary"></dt>
                    <dd class="text-base leading-snug text-primary">Single donations</dd>
                </div>

                <div class="flex flex-col items-center gap-2 rounded-2xl bg-white/60 p-6 text-center">
                    <dt class="text-5xl font-extrabold tracking-tight text-primary"></dt>
                    <dd class="text-base leading-snug text-primary">Monthly donations</dd>
                </div>

            </dl>
        </section>

        <!-- Impact Overview (dark band) -->
        <section class="bg-home-divider flex flex-col items-center justify-center gap-6 px-4 py-10 text-white">
            <div class="w-full max-w-md border-b-2 border-white pb-5 text-center">
                <h2 class="text-3xl font-normal leading-tight">Your impact</h2>
            </div>

            <p class="text-center text-sm font-medium"></p>

            <div class="grid w-full max-w-screen-lg grid-cols-1 gap-6 text-center sm:grid-cols-3">
                <div>
                    <h3 class="text-4xl font-extrabold tracking-tight"></h3>
                </div>
                <div>
                    <h3 class="text-4xl font-extrabold tracking-tight"></h3>
                </div>
                <div>
                    <h3 class="text-4xl font-extrabold tracking-tight"></h3>
                </div>
            </div>
        </section>

        <!-- Monthly Overview (light) -->
        <section class="bg-white-blue text-primary px-4 py-16">
            <div class="mx-auto max-w-screen-lg flex flex-col gap-16">

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    {{-- @foreach($donationsByMonth as $month => $donations) --}}

                    <article class="min-h-48 rounded-2xl bg-white/60 p-6">

                        <header class="mb-5 text-center">
                            <h3 class="text-xl font-bold">
                                {{-- {{ $month }} --}}
                            </h3>
                        </header>

                        <div class="space-y-4">

                            {{-- @foreach($donations as $donation) --}}

                            <div class="flex items-center gap-4">
                                <div class="h-12 w-16 shrink-0 rounded-xl bg-[#053755]/10"></div>

                                <div class="flex-1">
                                    <h4 class="text-sm font-semibold underline"></h4>
                                    <p class="mt-1 text-xs font-medium"></p>
                                </div>
                            </div>

                            {{-- @endforeach --}}

                        </div>
                    </article>

                    {{-- @endforeach --}}

                </div>

                <!-- Previous Years -->
                <section class="text-center">
                    <!-- Year selection -->
                </section>

            </div>
        </section>

    </main>

    @include('recap.recap-dialog')
</x-main-layout>
