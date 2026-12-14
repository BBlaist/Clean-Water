<x-main-layout title="Edit project">

    <main class="min-h-screen bg-white-blue px-4 pb-16 pt-8 text-primary sm:px-6 sm:pt-10 lg:px-8">
        <h1 class="text-center text-3xl font-bold leading-tight sm:text-4xl">Edit project</h1>

        <section class="mx-auto mt-8 w-full max-w-4xl sm:mt-10" aria-labelledby="edit-project-title">

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h2 id="edit-project-title" class="text-xl font-semibold leading-snug sm:text-2xl">
                    Project details
                </h2>
                <a href="{{ route('projects') }}"
                   class="inline-flex min-h-12 shrink-0 items-center justify-center rounded-lg border border-water-ink
                          px-5 py-2 text-center text-base font-semibold leading-tight
                          hover:bg-[#d3def3] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                    Back to projects
                </a>
            </div>

            <div class="rounded-xl bg-water-navy p-5 text-white sm:p-8">
                <p class="mb-6 text-base leading-relaxed text-water-light sm:text-lg">
                    Update the information about this cleanup project.
                </p>

                <form action="{{ route('projects.update', $project->id) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-x-6 gap-y-6 sm:grid-cols-2">
                        <div class="min-w-0">
                            <label for="name" class="mb-2 block text-sm font-semibold text-water-cyan sm:text-base">
                                Project title
                            </label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name', $project->name) }}"
                                   maxlength="255" required
                                   class="min-h-12 w-full rounded-lg border border-water-divider bg-white px-4 py-2
                                          text-base text-primary
                                          focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                            @error('name')
                            <p class="mt-2 text-base text-red-300" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="min-w-0">
                            <label for="location" class="mb-2 block text-sm font-semibold text-water-cyan sm:text-base">
                                Location
                            </label>
                            <input type="text" id="location" name="location"
                                   value="{{ old('location', $project->location) }}"
                                   maxlength="255" required
                                   class="min-h-12 w-full rounded-lg border border-water-divider bg-white px-4 py-2
                                          text-base text-primary
                                          focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                            @error('location')
                            <p class="mt-2 text-base text-red-300" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="short_description"
                               class="mb-1 block text-sm font-semibold text-water-cyan sm:text-base">
                            Short description
                        </label>
                        <p id="short-description-help" class="mb-2 text-base text-water-light">
                            A brief introduction displayed on the projects page.
                        </p>
                        <textarea id="short_description" name="short_description"
                                  rows="3" maxlength="255" required
                                  aria-describedby="short-description-help"
                                  class="w-full rounded-lg border border-water-divider bg-white px-4 py-3
                                         text-base text-primary
                                         focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">{{ old('short_description', $project->short_description) }}</textarea>
                        @error('short_description')
                        <p class="mt-2 text-base text-red-300" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="mb-1 block text-sm font-semibold text-water-cyan sm:text-base">
                            Long description
                        </label>
                        <p id="description-help" class="mb-2 text-base text-water-light">
                            Describe the project, its purpose and environmental impact.
                        </p>
                        <textarea id="description" name="description"
                                  rows="8" maxlength="5000" required
                                  aria-describedby="description-help"
                                  class="w-full rounded-lg border border-water-divider bg-white px-4 py-3
                                         text-base text-primary
                                         focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">{{ old('description', $project->description) }}</textarea>
                        @error('description')
                        <p class="mt-2 text-base text-red-300" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <p class="mb-2 text-sm font-semibold text-water-cyan sm:text-base">Current image</p>
                        <img src="{{ asset($project->image_path) }}"
                             alt="Current image of {{ $project->name }}"
                             class="h-[250px] w-full rounded-xl object-cover">
                    </div>

                    <div>
                        <label for="image" class="mb-1 block text-sm font-semibold text-water-cyan sm:text-base">
                            Replace image (optional)
                        </label>
                        <p id="image-help" class="mb-2 text-base text-water-light">
                            JPG, PNG or WEBP. Maximum file size: 5 MB. Leave empty to keep the current image.
                        </p>
                        <input type="file" id="image" name="image"
                               accept="image/jpeg,image/png,image/webp"
                               aria-describedby="image-help"
                               class="block w-full rounded-lg border border-water-divider bg-white p-2 text-base text-primary
                                      file:mr-4 file:min-h-10 file:cursor-pointer file:rounded-lg file:border-0
                                      file:bg-water-cyan file:px-5 file:py-2 file:font-semibold file:text-water-ink
                                      focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                        @error('image')
                        <p class="mt-2 text-base text-red-300" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div
                        class="flex flex-col-reverse gap-3 border-t border-water-divider pt-5 sm:flex-row sm:justify-end">
                        <a href="{{ route('projects') }}"
                           class="inline-flex min-h-12 items-center justify-center rounded-lg border border-white
                                  px-5 py-2 text-base font-semibold leading-tight text-white
                                  hover:bg-white/10
                                  focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                            Cancel
                        </a>
                        <button type="submit"
                                class="inline-flex min-h-12 items-center justify-center rounded-lg bg-water-cyan
                                       px-5 py-2 text-base font-semibold leading-tight text-water-ink
                                       hover:bg-[#2aaec6]
                                       focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                            Save changes
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>

</x-main-layout>
