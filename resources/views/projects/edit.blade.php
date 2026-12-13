<x-main-layout title="Edit project">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <main class="min-h-screen bg-[#EDEDED] py-10 md:py-16">

        <section class="w-[90%] max-w-4xl mx-auto">

            <a href="{{ route('projects') }}"
               class="inline-block mb-6 text-sm font-medium text-[#003D56] hover:underline">
                &larr; Back to projects
            </a>

            <div class="bg-white rounded-lg p-6 md:p-10 shadow-sm">

                <header class="mb-8 pb-6 border-b border-gray-200">

                    <h1 class="text-2xl md:text-3xl font-semibold text-[#003D56]">
                        Edit project
                    </h1>

                    <p class="text-sm md:text-base text-gray-500 mt-2">
                        Update the information about this cleanup project.
                    </p>

                </header>

                <form action="{{ route('projects.update', $project->id) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="space-y-6">

                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label for="name" class="block mb-2 font-medium">
                                Project title
                            </label>

                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $project->name) }}"
                                   maxlength="255"
                                   required
                                   class="w-full rounded-md border border-gray-300 px-4 py-3 focus:border-[#2DBBD0] focus:ring-[#2DBBD0]">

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
                                   value="{{ old('location', $project->location) }}"
                                   maxlength="255"
                                   required
                                   class="w-full rounded-md border border-gray-300 px-4 py-3 focus:border-[#2DBBD0] focus:ring-[#2DBBD0]">

                            @error('location')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div>
                        <label for="short_description" class="block mb-2 font-medium">
                            Short description
                        </label>

                        <p class="text-sm text-gray-500 mb-3">
                            A brief introduction displayed on the projects page.
                        </p>

                        <textarea id="short_description"
                                  name="short_description"
                                  rows="3"
                                  maxlength="255"
                                  required
                                  class="w-full rounded-md border border-gray-300 px-4 py-3 focus:border-[#2DBBD0] focus:ring-[#2DBBD0]">{{ old('short_description', $project->short_description) }}</textarea>

                        @error('short_description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block mb-2 font-medium">
                            Long description
                        </label>

                        <p class="text-sm text-gray-500 mb-3">
                            Describe the project, its purpose and environmental impact.
                        </p>

                        <textarea id="description"
                                  name="description"
                                  rows="8"
                                  maxlength="255"
                                  required
                                  class="w-full rounded-md border border-gray-300 px-4 py-3 focus:border-[#2DBBD0] focus:ring-[#2DBBD0]">{{ old('description', $project->description) }}</textarea>

                        @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>

                        <p class="block mb-2 font-medium">
                            Current image
                        </p>

                        <img src="{{ asset($project->image_path) }}"
                             alt="Current image of {{ $project->name }}"
                             class="w-full h-[250px] object-cover rounded-lg">

                    </div>

                    <div>

                        <label for="image" class="block mb-2 font-medium">
                            Replace image (optional)
                        </label>

                        <div class="border-2 border-dashed border-gray-300 rounded-lg bg-gray-50 p-6">

                            <input type="file"
                                   id="image"
                                   name="image"
                                   accept="image/jpeg,image/png,image/webp"
                                   aria-describedby="image-help"
                                   class="block w-full text-sm text-gray-600
                                          file:mr-4
                                          file:py-2
                                          file:px-5
                                          file:rounded-md
                                          file:border-0
                                          file:bg-[#2DBBD0]
                                          file:text-[#003D56]
                                          file:font-semibold
                                          file:cursor-pointer
                                          hover:file:bg-[#24A9BD]">

                            <p id="image-help" class="text-sm text-gray-500 mt-3">
                                JPG, PNG or WEBP. Maximum file size: 5 MB.
                                Leave empty to keep the current image.
                            </p>

                        </div>

                        @error('image')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror

                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-6 border-t border-gray-200">

                        <a href="{{ route('projects') }}"
                           class="text-center px-6 py-3 rounded-lg border border-gray-300 text-[#003D56] hover:bg-gray-100 transition">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-6 py-3 rounded-lg bg-[#2DBBD0] text-[#003D56] font-semibold hover:bg-[#24A9BD] transition cursor-pointer">
                            Save changes
                        </button>

                    </div>

                </form>

            </div>

        </section>

    </main>
</x-main-layout>
