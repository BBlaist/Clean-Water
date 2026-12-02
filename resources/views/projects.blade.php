<x-main-layout title="Projects">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <div class="min-h-screen bg-[#EDEDED] pb-10">

        <img alt="Ocean with cleaning net" src="{{ asset('images/projects-banner.webp') }}"
             class="w-full h-[35vh] md:h-[65vh] object-cover">

        <main class="relative w-[70%] mx-auto -mt-[9vh] md:-mt-32">

            <section class="bg-white rounded-lg p-[9%] text-black">
                <h1 class="text-lg md:text-2xl mb-2">
                    The Cleanup Project
                </h1>

                <div class="text-xs md:text-base leading-tight space-y-4">
                    <p>
                        At CleanWater, we are committed to creating a cleaner and healthier future for our oceans.
                        Through
                        innovative technologies and sustainable solutions, our projects focus on removing plastic waste
                        from
                        oceans and rivers while preventing further pollution from reaching marine ecosystems.
                    </p>

                    <p>
                        From large-scale ocean cleanup operations to intercepting plastic in polluted rivers, every
                        project
                        contributes to protecting marine wildlife, restoring natural environments, and reducing the
                        global
                        impact of plastic pollution.
                    </p>

                    <p>
                        Together with our supporters, partners, and local communities, we are working towards a future
                        where
                        clean oceans are a reality. Every contribution makes a difference and brings us one step closer
                        to
                        achieving our mission.
                    </p>
                </div>
            </section>

            <section class="mt-10 md:mt-16 space-y-10 md:space-y-16">

                <article class="bg-[#051833] rounded-lg p-2 md:p-4 text-white">
                    <div class="flex justify-between items-center">
                        <h2 class="text-base md:text-2xl">Project Spain</h2>
                        <span class="text-base md:text-xl">Donated ✓</span>
                    </div>

                    <div class="flex gap-2 md:gap-4">
                        <img src="{{ asset('images/project-spain.jpg') }}"
                             class="w-[43%] aspect-[5/4] object-cover rounded-md">

                        <div class="flex flex-col justify-between flex-1 py-2">
                            <p class="text-xs md:text-base leading-tight">
                                Project Spain aims to reduce plastic pollution along Spain's coastline and protect
                                marine
                                ecosystems for a cleaner future.
                            </p>

                            <a href="#" class="bg-[#4DB3CA] rounded-lg py-2 mt-3 text-center text-xs md:text-base">
                                Read more
                            </a>
                        </div>
                    </div>
                </article>

                <article class="bg-[#051833] rounded-lg p-2 md:p-4 text-white">
                    <h2 class="text-base md:text-2xl">Project India</h2>

                    <div class="flex gap-2 md:gap-4">
                        <img src="{{ asset('images/project-india.jpeg') }}"
                             class="w-[43%] aspect-[5/4] object-cover rounded-md">

                        <div class="flex flex-col justify-between flex-1 py-2">
                            <p class="text-xs md:text-base leading-tight">
                                Project India focuses on removing plastic waste from rivers and waterways, preventing
                                pollution from reaching the ocean and protecting local ecosystems.
                            </p>

                            <a href="#" class="bg-[#4DB3CA] rounded-lg py-2 mt-3 text-center text-xs md:text-base">
                                Read more
                            </a>
                        </div>
                    </div>
                </article>

            </section>
        </main>
    </div>
</x-main-layout>
