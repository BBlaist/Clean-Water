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
                        $hasDonated = $project->has_donated ?? false;
                    @endphp

                    <div class="group min-w-0">
                        <article class="relative flex h-full min-w-0 flex-col rounded-2xl border border-water-cyan bg-white/60 p-4
                                        group-hover:shadow-md group-hover:shadow-water-navy/20
                                        motion-safe:transition motion-safe:duration-200 motion-safe:group-hover:-translate-y-0.5">
                            <div class="relative">
                                <img src="{{ $projectImageUrl }}"
                                     alt=""
                                     loading="lazy"
                                     decoding="async"
                                     class="aspect-[4/3] w-full rounded-xl bg-water-light object-cover">

                                @if ($hasDonated)
                                    <p class="pointer-events-none absolute left-3 top-3 inline-flex items-center gap-2
                                              rounded-full bg-water-navy py-2 pl-2.5 pr-4 text-sm font-bold leading-tight
                                              text-white shadow-md ring-1 ring-white/70">
                                        <svg aria-hidden="true" viewBox="0 0 20 20" class="h-5 w-5 shrink-0 text-water-cyan">
                                            <circle cx="10" cy="10" r="10" fill="currentColor" />
                                            <path d="m5.5 10 3 3 6-6" fill="none" stroke="currentColor" class="text-water-navy"
                                                  stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        You donated
                                    </p>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col gap-3 pt-4">
                                <div class="space-y-2">
                                    <h2 class="break-words text-xl font-bold leading-tight">{{ $project->name }}</h2>

                                    @if (filled($project->short_description))
                                        <p class="line-clamp-3 break-words leading-relaxed text-[#416171]">
                                            {{ $project->short_description }}
                                        </p>
                                    @endif
                                </div>

                                <div class="mt-auto grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-stretch gap-2">
                                    @can('update', $project)
                                        <a href="{{ route('projects.edit', $project->id) }}"
                                           aria-label="Edit project {{ $project->name }}"
                                           class="relative z-20 col-start-1 row-start-1 inline-flex min-h-[44px] items-center
                                                  justify-center rounded-xl border border-water-ink/20 px-1 py-2 text-sm font-semibold
                                                  hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                                            Edit
                                        </a>
                                    @endcan

                                    <button type="button"
                                            data-open-project
                                            aria-controls="{{ $projectDialogId }}"
                                            aria-haspopup="dialog"
                                            aria-label="View project details for {{ $project->name }}"
                                            class="col-start-2 row-start-1 inline-flex min-h-[44px] cursor-pointer items-center
                                                   justify-center rounded-xl bg-primary-blue px-3 py-2 text-sm font-semibold text-primary
                                                   transition sm:px-4
                                                   after:absolute after:inset-0 after:z-10 after:content-['']
                                                   hover:bg-[#2aaec6] focus-visible:outline focus-visible:outline-2
                                                   focus-visible:outline-offset-2 focus-visible:outline-[#053755]">
                                        View project
                                    </button>

                                    @can('delete', $project)
                                        <form action="{{ route('projects.destroy', $project->id) }}"
                                              class="relative z-20 col-start-3 row-start-1 flex"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this project?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    aria-label="Delete project {{ $project->name }}"
                                                    class="min-h-[44px] w-full cursor-pointer rounded-xl border border-red-300 px-1 py-2
                                                           text-sm font-semibold text-red-700 hover:bg-red-50 focus-visible:outline
                                                           focus-visible:outline-2 focus-visible:outline-offset-2">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </article>
                    </div>

                    <dialog id="{{ $projectDialogId }}"
                            aria-labelledby="{{ $projectDialogId }}-title"
                            closedby="any"
                            class="fixed inset-0 m-auto max-h-[calc(100dvh_-_2rem)] w-[calc(100%_-_2rem)] max-w-5xl
                                   overflow-y-auto overscroll-contain rounded-2xl bg-water-light text-primary shadow-xl backdrop:bg-[#053755]/70">
                        <div class="flex items-start justify-between gap-4 bg-water-navy px-5 py-5 text-white sm:px-7">
                            <div class="min-w-0 space-y-1">
                                <h2 id="{{ $projectDialogId }}-title" class="break-words text-2xl font-bold leading-tight sm:text-3xl">
                                    {{ $project->name }}
                                </h2>
                                @if ($hasDonated)
                                    <p class="font-semibold text-water-cyan">You donated to this project</p>
                                @endif
                            </div>

                            <form method="dialog" class="shrink-0">
                                <button type="submit"
                                        autofocus
                                        class="min-h-[44px] cursor-pointer rounded-xl bg-water-cyan px-4 py-2 text-sm
                                               font-semibold text-water-ink hover:bg-water-light focus-visible:outline
                                               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-water-cyan">
                                    Close
                                </button>
                            </form>
                        </div>

                        <div class="grid gap-6 p-5 sm:p-7 md:grid-cols-[minmax(0,2fr)_minmax(0,3fr)] md:gap-8">
                            <div class="relative mx-auto aspect-square w-full max-w-xs self-start overflow-hidden rounded-2xl bg-water-navy md:max-w-none">
                                <img src="{{ $projectImageUrl }}"
                                     alt="Project image for {{ $project->name }}"
                                     loading="lazy"
                                     decoding="async"
                                     class="absolute inset-0 h-full w-full object-cover">
                            </div>

                            <div class="min-w-0 space-y-5">
                                @if (filled($project->location))
                                    <dl>
                                        <dt class="text-sm font-semibold">Location</dt>
                                        <dd class="break-words text-base text-[#416171]">{{ $project->location }}</dd>
                                    </dl>
                                @endif

                                @if (filled($project->short_description))
                                    <p class="whitespace-pre-line break-words border-l-4 border-water-cyan pl-4 text-lg font-semibold leading-relaxed">{{ $project->short_description }}</p>
                                @endif

                                @if (filled($project->description))
                                    <div class="border-t border-water-ink/20 pt-5">
                                        <h3 class="text-lg font-bold">Description</h3>
                                        <p class="mt-2 whitespace-pre-line break-words text-base leading-relaxed text-[#416171]">{{ $project->description }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </dialog>
                @empty
                    <p class="col-span-full rounded-2xl bg-white/60 p-8 text-center">
                        No projects have been added yet.
                    </p>
                @endforelse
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
