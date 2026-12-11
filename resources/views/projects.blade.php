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
                @auth
                    <div class="mt-8 flex justify-end">
                        <a href="{{ route('projects.create') }}"
                           class="bg-primary text-white px-6 py-3 rounded-lg hover:opacity-80 transition">
                            + Create project
                        </a>
                    </div>
                @endauth
                @foreach($projects as $project)
                    <article class="bg-white rounded-lg overflow-hidden flex flex-col md:flex-row">
                        <img src="{{ asset($project->image_path) }}"
                             alt="image of {{ $project->name }}"
                             class="w-full md:w-1/2 object-cover">

                        <div class="p-6 md:p-10 flex flex-col justify-center">
                            <h2 class="text-xl md:text-2xl mb-4">
                                {{ $project->name }}
                            </h2>

                            <p class="text-sm md:text-base">
                                {{ $project->short_description }}
                            </p>

                            @auth
                                @if ($project->id === 1)
                                    <p class="mt-4 self-start rounded-full bg-white-blue px-3 py-1 text-sm font-semibold text-primary">
                                        You donated to this project
                                    </p>
                                @endif
                            @endauth
                        </div>
                    </article>
                @endforeach
            </section>
        </main>
    </div>
</x-main-layout>
