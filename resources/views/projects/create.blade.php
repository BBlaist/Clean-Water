<x-main-layout title="Create project">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <main class="min-h-screen bg-[#EDEDED] py-12">

        <section class="w-[90%] md:w-[70%] mx-auto bg-white rounded-lg p-6 md:p-12">

            <a href="{{ route('projects.index') }}"
               class="text-primary hover:underline">
                &larr; Back to projects
            </a>

            <h1 class="text-2xl md:text-3xl mt-6 mb-2">
                Create a new project
            </h1>

            <p class="text-gray-600 mb-8">
                Add a new cleanup project to the website.
            </p>

            <form action="{{ route('projects.store') }}"
                  method="POST"
                  class="space-y-6">

                @csrf

                <div>
                    <label for="name" class="block mb-2 font-medium">
                        Project title
                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           class="w-full border-gray-300 rounded-lg"
                           placeholder="Project name">

                    @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="location" class="block mb-2 font-medium">
                        Location
                    </label>

                    <input type="text"
                           id="location"
                           name="location"
                           value="{{ old('location') }}"
                           required
                           class="w-full border-gray-300 rounded-lg"
                           placeholder="Country or city">

                    @error('location')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="short_description" class="block mb-2 font-medium">
                        Short description
                    </label>

                    <textarea id="short_description"
                              name="short_description"
                              rows="3"
                              maxlength="500"
                              required
                              class="w-full border-gray-300 rounded-lg"
                              placeholder="A short introduction to the project">{{ old('short_description') }}</textarea>

                    @error('short_description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="long_description" class="block mb-2 font-medium">
                        Long description
                    </label>

                    <textarea id="long_description"
                              name="long_description"
                              rows="10"
                              required
                              class="w-full border-gray-300 rounded-lg"
                              placeholder="Write the full project description">{{ old('long_description') }}</textarea>

                    @error('long_description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-4">

                    <a href="{{ route('projects.index') }}"
                       class="px-6 py-3 rounded-lg border border-gray-300">
                        Cancel
                    </a>

                    <button type="submit"
                            class="bg-primary text-white px-6 py-3 rounded-lg hover:opacity-80">
                        Create project
                    </button>

                </div>

            </form>

        </section>

    </main>
</x-main-layout>
