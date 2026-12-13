<x-main-layout title="Projects">

    <div class="min-h-screen bg-[#EDEDED] pb-10">

        <img alt="Ocean with cleaning net"
             src="{{ asset('images/projects-banner.webp') }}"
             class="w-full h-[35vh] md:h-[65vh] object-cover">

        <main class="relative w-[90%] md:w-[70%] mx-auto -mt-[9vh] md:-mt-32">

            <section class="bg-white rounded-lg p-[9%] text-black">

                <h1 class="text-xl md:text-3xl text-[#003D56] font-semibold mb-4">
                    The Cleanup Project
                </h1>

                <div class="text-sm md:text-base leading-relaxed space-y-4">

                    <p>
                        At CleanWater, we are committed to creating a cleaner and healthier future for our oceans.
                        Through innovative technologies and sustainable solutions, our projects focus on removing
                        plastic waste
                        from oceans and rivers while preventing further pollution from reaching marine ecosystems.
                    </p>

                    <p>
                        From large-scale ocean cleanup operations to intercepting plastic in polluted rivers, every
                        project contributes to protecting marine wildlife, restoring natural environments, and reducing
                        the
                        global impact of plastic pollution.
                    </p>

                    <p>
                        Together with our supporters, partners, and local communities, we are working towards a future
                        where clean oceans are a reality. Every contribution makes a difference and brings us one step
                        closer
                        to achieving our mission.
                    </p>

                </div>

            </section>

            <section class="mt-10 md:mt-16">

                <div class="flex flex-wrap items-center justify-between gap-4 mb-8">

                    <h2 class="text-xl md:text-2xl font-semibold text-[#003D56]">
                        Our projects
                    </h2>

                    @auth
                        <a href="{{ route('projects.create') }}"
                           class="bg-[#2DBBD0] text-[#003D56] font-medium px-6 py-3 rounded-lg hover:bg-[#24A9BD] transition">
                            + Create project
                        </a>
                    @endauth

                </div>

                @if(session('success'))
                    <div role="status"
                         class="bg-green-100 text-green-800 rounded-lg p-4 mb-8">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="space-y-8 md:space-y-10">

                    @foreach($projects as $project)

                        <article class="bg-white rounded-lg overflow-hidden flex flex-col md:flex-row">

                            <div class="w-full md:w-1/2 h-[220px] md:h-[380px] shrink-0">

                                <img src="{{ asset($project->image_path) }}"
                                     alt="Image of {{ $project->name }}"
                                     class="w-full h-full object-cover object-center">

                            </div>

                            <div class="w-full md:w-1/2 min-w-0 p-6 md:p-10 flex flex-col justify-center">

                                <p class="text-sm font-medium text-gray-500 mb-2">
                                    {{ $project->location }}
                                </p>

                                <h2 class="text-xl md:text-2xl font-semibold text-[#003D56] mb-4 line-clamp-2 break-words">
                                    {{ $project->name }}
                                </h2>

                                <p class="text-sm md:text-base text-gray-700 leading-relaxed line-clamp-4 break-words">
                                    {{ $project->short_description }}
                                </p>

                                @auth
                                    @if ($project->id === 1)
                                        <p class="mt-4 self-start rounded-full bg-[#E3EAFC] px-4 py-2 text-sm font-semibold text-[#003D56]">
                                            You donated to this project
                                        </p>
                                    @endif
                                @endauth
                                @auth

                                    <div class="flex flex-wrap items-center gap-3 mt-5">

                                        <a href="{{ route('projects.edit', $project->id) }}"
                                           class="px-5 py-2 rounded-lg bg-[#2DBBD0] text-[#003D56] text-sm font-medium hover:bg-[#24A9BD] transition">
                                            Edit project
                                        </a>

                                        <form action="{{ route('projects.destroy', $project->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this project?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="px-5 py-2 rounded-lg border border-red-500 text-red-600 text-sm font-medium hover:bg-red-50 transition cursor-pointer">
                                                Delete project
                                            </button>

                                        </form>

                                    </div>

                                @endauth

                            </div>

                        </article>

                    @endforeach

                </div>

            </section>

        </main>

    </div>
    <header class="bg-home-hero min-h-[400px] flex flex-col items-center justify-center px-6 text-white">
        <div class="w-full max-w-lg border-b-2 border-white pb-5 text-center">
            <h1 class="text-5xl font-normal leading-tight">
                Our projects
            </h1>
        </div>

        <div class="mt-3 flex items-center gap-4">
            <a href="{{ route('year-overview') }}"
               class="w-44 bg-primary-blue text-primary hover:bg-[#2aaec6] rounded-xl px-8 py-4 text-center transition">
                Yearly recap
            </a>
            <button type="button" data-donate
                    class="w-44 bg-primary-blue text-primary hover:bg-[#2aaec6] rounded-xl px-8 py-4 text-center transition">
                Donate now
            </button>
        </div>
    </header>

    <main>
        <section class="bg-water-light flex flex-col items-center justify-center px-4 py-8 text-primary">
            <h2 class="text-xl font-bold mb-4 text-center">The Cleanup Project</h2>

            <p class="w-full max-w-screen-lg pb-5 text-center">
                At CleanWater, we are committed to creating a cleaner and healthier future for our oceans.
                Through innovative technologies and sustainable solutions, our projects focus on removing
                plastic waste from oceans and rivers while preventing further pollution from reaching marine
                ecosystems.
            </p>
            <p class="w-full max-w-screen-lg pb-5 text-center mt-2">
                From large-scale ocean cleanup operations to intercepting plastic in polluted rivers, every
                project contributes to protecting marine wildlife, restoring natural environments, and
                reducing the global impact of plastic pollution.
            </p>
            <p class="w-full max-w-screen-lg text-center mt-2">
                Together with our supporters, partners, and local communities, we are working towards a future
                where clean oceans are a reality. Every contribution makes a difference and brings us one step
                closer to achieving our mission.
            </p>
        </section>

        <section class="bg-white-blue text-primary px-4 py-16">
            <div class="mx-auto max-w-screen-lg grid gap-6 md:grid-cols-2">
                @foreach($projects as $project)
                    <article class="flex flex-col rounded-3xl bg-[#233a54] p-8 text-white">
                        <img src="{{ asset($project->image_path) }}"
                             alt="image of {{ $project->name }}"
                             class="w-full h-48 object-cover rounded-2xl">

                        <h2 class="mt-6 text-2xl font-bold">{{ $project->name }}</h2>

                        <p class="mt-3 text-base leading-snug">
                            {{ $project->short_description }}
                        </p>

                        @auth
                            @if ($project->id === 1)
                                <p class="mt-6 self-start rounded-xl bg-[#6dbed3] px-4 py-2 text-sm font-semibold text-[#233a54]">
                                    You donated to this project
                                </p>
                            @endif
                        @endauth
                    </article>
                @endforeach
            </div>
        </section>

        <section class="bg-home-bottom flex flex-col items-center justify-center px-4 py-12 text-white">
            <div class="w-full mt-6 max-w-md border-b-2 border-white pb-5 text-center">
                <h2 class="text-5xl font-normal leading-tight">
                    Help us clean up
                </h2>
            </div>

            <button type="button" data-donate
                    class="mt-4 mb-6 bg-[#33c1d9] hover:bg-[#2aaec6] text-primary rounded-xl px-8 py-4 transition">
                Donate now
            </button>
        </section>
    </main>

    @include('components.donation-popup')
    <script>
        const dialog = document.getElementById('donation-popup')
        document.querySelectorAll('[data-donate]').forEach(btn => {
            btn.addEventListener('click', () => dialog.showModal())
        })
    </script>

</x-main-layout>
