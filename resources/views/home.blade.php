<x-main-layout title="Home">

    <header class="bg-home-hero min-h-[400px] flex flex-col items-center justify-center px-6 text-white ">

        <div class="w-full max-w-lg border-b-2 border-white pb-5 text-center">
            <h1 class="text-5xl font-normal leading-tight">
                Help clean up<br>the world
            </h1>
        </div>

        <div class="mt-3 mb-6 sm:mb-0 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
            <a href="{{ route('year-overview') }}"
               class="w-full sm:w-44 bg-primary-blue text-primary hover:bg-[#2aaec6] rounded-xl px-8 py-4 text-center transition">
                Yearly recap
            </a>
            <a href="#" id="donate"
               class="w-full sm:w-44 bg-primary-blue text-primary hover:bg-[#2aaec6] rounded-xl px-8 py-4 text-center transition">
                Donate now
            </a>
        </div>

    </header>
    <main>
        <section class="bg-white-blue py-10">
            <dl class="mx-auto flex max-w-5xl flex-col gap-6 px-6 sm:flex-row">


                <div class="flex flex-1 flex-col items-center gap-4 rounded-2xl bg-white/60 p-6 text-center">
                    <div class="relative h-24 w-full overflow-hidden rounded-xl bg-[#053755]/10">
                        <svg viewBox="0 0 120 40" preserveAspectRatio="none"
                             class="absolute bottom-0 h-4/5 w-full fill-[#2a8fb0]">
                            <path d="M0 10 Q15 2 30 10 T60 10 T90 10 T120 10 V40 H0Z"/>
                        </svg>

                        <svg viewBox="0 0 120 40" preserveAspectRatio="none"
                             class="absolute bottom-0 h-3/5 w-full fill-[#33c1d9]">
                            <path d="M0 8 Q15 16 30 8 T60 8 T90 8 T120 8 V40 H0Z"/>
                        </svg>
                    </div>
                    <dt class="text-5xl font-extrabold tracking-tight text-primary">70M+</dt>
                    <dd class="max-w-[16rem] text-base leading-snug text-primary">kilograms of trash removed from the
                        environment
                    </dd>
                </div>


                <div class="flex flex-1 flex-col items-center gap-4 rounded-2xl bg-white/60 p-6 text-center">
                    <svg viewBox="0 0 100 100" class="h-24 w-24 -rotate-90">
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#053755" stroke-opacity=".1"
                                stroke-width="12"/>

                        <circle cx="50" cy="50" r="40" fill="none" stroke="#33c1d9" stroke-opacity=".5"
                                stroke-width="12"
                                stroke-dasharray="12.57 251.33"/>

                        <circle cx="50" cy="50" r="40" fill="none" stroke="#33c1d9" stroke-width="12"
                                stroke-dasharray="5.03 251.33"/>
                    </svg>
                    <dt class="text-5xl font-extrabold tracking-tight text-primary">2-5%</dt>
                    <dd class="max-w-[16rem] text-base leading-snug text-primary">of riverine plastic emissions stopped
                        worldwide
                    </dd>
                </div>


                <div class="flex flex-1 flex-col items-center gap-4 rounded-2xl bg-white/60 p-6 text-center">
                    <div class="grid h-24 grid-cols-10 content-center gap-1.5">
                        @for ($i = 0; $i < 100; $i++)
                            <span class="h-1.5 w-1.5 rounded-full bg-[#33c1d9]"></span>
                        @endfor
                    </div>
                    <dt class="text-5xl font-extrabold tracking-tight text-primary">100+</dt>
                    <dd class="max-w-[16rem] text-base leading-snug text-primary">peer-reviewed scientific
                        publications
                    </dd>
                </div>

            </dl>
        </section>


        <section class="bg-home-divider flex flex-col items-center justify-center px-4 text-white p-4 pt-8 pb-8">
            <p class="w-full max-w-screen-lg  border-white pb-5 text-center align-middle">

                Our cleaning technologies are deployed around the world as we conduct the largest cleanup in history.
                For over ten years, Clean water has been researching, extracting, and monitoring plastic pollution
                in
                oceans and rivers globally with tens of millions of kilograms removed to date.Trillions of pieces of
                plastic pollute our oceans today, and the problem is worsening.
            </p>
            <p class="w-full max-w-screen-lg  border-white pb-5 text-center align-middle mt-2">
                This plastic has a devastating impact on marine wildlife and ecosystems. Plastics can persist for
                many decades, continuously degrading into
                microplastics. These can be ingested by wildlife and later enter the human food chain. Plastic
                pollution is a global crisis requiring urgent action.</p>
            </p>

            </div>


        </section>

        <section class="bg-white-blue text-primary px-4 py-16">
            <div class="mx-auto max-w-screen-lg flex flex-col gap-16">


                <article class="grid items-center gap-10 md:grid-cols-2">
                    <div>
                        <h2 class="text-xl font-bold">What and how?</h2>
                        <p class="mt-6">
                            Clean water is a non-profit organization developing and scaling solutions to rid the oceans
                            of
                            plastic. To achieve this objective, we clean legacy pollution from the garbage patches as
                            well
                            as from coastal ecosystems, stop plastic flows from rivers or waterways, and support
                            initiatives
                            to reduce fishing gear inflow.
                        </p>
                    </div>
                    <img src="{{ asset('images/home/Pollution.jpg') }}"
                         alt="Plastic pollution in the ocean"
                         class="w-full h-64 object-cover rounded-2xl">
                </article>


                <article class="grid items-center gap-10 md:grid-cols-2">
                    <img src="{{ asset('images/home/CleanUp.jpg') }}"
                         alt="People cleaning up a beach"
                         class="w-full h-64 object-cover rounded-2xl ">
                    <div>
                        <h2 class="text-xl font-bold">Sources of plastic pollution</h2>
                        <p class="mt-6">
                            Rivers are the main source of ocean plastic pollution, but there is another major source of
                            plastic in the Great Pacific Garbage Patch, fishing gear. Where most plastic in coastal
                            waters
                            comes from land-based sources, the Great Pacific Garbage Patch is different. In fact, our
                            research shows that about 80% of water in the GPGP comes from fishing activities at sea.
                        </p>
                    </div>
                </article>

            </div>
        </section>

        <section class="bg-home-bottom flex flex-col items-center justify-center  px-4 py-12 text-white">

            <div class="w-full mt-6 max-w-md border-b-2 border-white pb-5 text-center">
                <h2 class="text-5xl font-normal leading-tight">
                    Want to find out<br>more?
                </h2>
            </div>

            <a href="#"
               class="mt-4 mb-6 bg-[#33c1d9] hover:bg-[#2aaec6] text-primary rounded-xl px-8 py-4 transition">
                Our Mission
            </a>

        </section>

    </main>
    @include('components.donation-popup')
    <script>
        const dialog = document.getElementById('donation-popup')
        document.getElementById('donate').addEventListener('click', () => {
            dialog.showModal();
        })
    </script>

</x-main-layout>


