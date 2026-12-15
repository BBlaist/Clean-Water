<x-main-layout title="Projects">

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

            @can('create', \App\Models\Project::class)
                <a href="{{ route('projects.create') }}" :active="request()->routeIs('projects.create')"
                   class="w-44 bg-primary-blue text-primary hover:bg-[#2aaec6] rounded-xl mt-10 px-8 py-4 text-center transition">
                    New project
                </a>
            @endcan
        </section>

        <section aria-label="Projects" class="bg-white-blue px-4 py-10 text-primary sm:px-6 sm:py-14">
            <div class="mx-auto grid max-w-6xl grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($projects as $project)
                    @php
                        $projectDialogId = 'project-details-'.$project->id;
                        $projectImageUrl = asset($project->image_path ?: 'images/projects-banner.webp');
                    @endphp

                    <div class="group min-w-0">
                        <article class="relative flex h-full min-w-0 flex-col rounded-2xl border border-water-cyan bg-white/60 p-4
                                        group-hover:shadow-md group-hover:shadow-water-navy/20
                                        motion-safe:transition motion-safe:duration-200 motion-safe:group-hover:-translate-y-0.5">
                            <img src="{{ $projectImageUrl }}"
                                 alt=""
                                 loading="lazy"
                                 decoding="async"
                                 class="aspect-[4/3] w-full rounded-xl bg-water-light object-cover">

                            <div class="flex flex-1 flex-col gap-3 pt-4">
                                <div class="space-y-2">
                                    <h2 class="break-words text-xl font-bold leading-tight">{{ $project->name }}</h2>

                                    @if (filled($project->short_description))
                                        <p class="line-clamp-3 break-words leading-relaxed text-[#416171]">
                                            {{ $project->short_description }}
                                        </p>
                                    @endif
                                </div>

                        @auth
                            @if ($project->id === 1)
                                <p class="mt-6 self-start rounded-xl bg-[#6dbed3] px-4 py-2 text-sm font-semibold text-[#233a54]">
                                    You donated to this project
                                </p>
                            @endif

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
        document.querySelectorAll('[data-open-project]').forEach(button => {
            const projectDetails = document.getElementById(button.getAttribute('aria-controls'));
            button.addEventListener('click', () => projectDetails.showModal());
        });

        const dialog = document.getElementById('donation-popup')
        document.querySelectorAll('[data-donate]').forEach(btn => {
            btn.addEventListener('click', () => dialog.showModal())
        })
    </script>

</x-main-layout>
