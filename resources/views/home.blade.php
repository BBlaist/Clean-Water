<x-main-layout title="Home">

    <header class="bg-home-hero min-h-[400px] flex flex-col items-center justify-center px-4 text-white">

        <div class="w-full max-w-lg border-b-2 border-white pb-5 text-center">
            <h1 class="text-5xl font-normal leading-tight">
                Help clean up<br>the world
            </h1>
        </div>

        <div class="mt-6 flex items-center gap-4">
            <a href="#" class="bg-[#33c1d9] hover:bg-[#2aaec6] text-[#053755] rounded-xl px-8 py-4 transition">
                Yearly recap
            </a>
            <a href="#" id="donation-popup"
               class="bg-[#33c1d9] hover:bg-[#2aaec6] text-[#053755] uppercase rounded-xl px-8 py-4 transition">
                Donate now
            </a>
        </div>

    </header>

    <main>
        <section class="bg-[#053755] flex flex-col items-center justify-center px-4 text-white p-4 pt-8">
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

        <section class="bg-[#E3EBFF] text-[#053755] px-4 py-16">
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

        <section class="bg-[#053755] flex flex-col items-center justify-center px-4 py-12 text-white">

            <div class="w-full max-w-md border-b-2 border-white pb-5 text-center">
                <h2 class="text-5xl font-normal leading-tight">
                    Want to find out<br>more?
                </h2>
            </div>

            <a href="#" class="mt-6 bg-[#33c1d9] hover:bg-[#2aaec6] text-[#053755] rounded-xl px-8 py-4 transition">
                Our Mission
            </a>

        </section>

    </main>
    @include('components.donation-popup')
    <script>
        const dialog = document.getElementById('donation-popup')
        document.getElementById('donate').addEventListener('click', ()=>{
            dialog.showModal();
        })
    </script>

</x-main-layout>


