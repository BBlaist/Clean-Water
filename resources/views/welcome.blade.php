<x-guest-layout>
    <header>
        <h1 class="text-red-500">Yearly recap</h1>
        <x-secondary-button id="open-recap-dialog">Open wrapped message</x-secondary-button>
    </header>

    <main>
        <h2>Hier komt het jaaroverzicht</h2>
    </main>

    <dialog class="bg-transparent size-fit">
        <div class=" flex items-center gap-4">
            <button id="previous-slide" class="rounded-full bg-gray-400 bg-opacity-75 p-3" aria-label="Previous slide">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6-6-6 6-6"/>
                </svg>
            </button>

            <div class="relative">
                <button id="close-recap-dialog" class="absolute top-0 -right-5 text-lg text-white">X</button>

                <div class="recap-slide">
                    <img class="size-96" src="{{ asset('images/first-slide.png') }}" alt="Ocean background, Text: You were an ocean guardian! You donated 13 times!">
{{--                    @include('recap.first-slide')--}}
                </div>
                <div class="recap-slide hidden">
                    <img class="size-96" src="{{ asset('images/second-slide.png') }}" alt="Ocean background, Text: You were an ocean guardian! You donated 13 times!">
{{--                    @include('recap.second-slide')--}}
                </div>
                <div class="recap-slide hidden">
{{--                    <img class="size-96" src="{{ asset('images/third-slide.png') }}" alt="Ocean background, Text: You were an ocean guardian! You donated 13 times!">--}}
                    @include('recap.third-slide')
                </div>
                <div class="recap-slide hidden">
                    <img class="size-96" src="{{ asset('images/fourth-slide.png') }}" alt="Ocean background, Text: You were an ocean guardian! You donated 13 times!">
{{--                    @include('recap.fourth-slide')--}}
                    <video class="size-96 absolute top-0 left-0" controls>
                        <source src="{{ asset('images/cleanwater_thankyou_video_15s.mp4') }}" type="video/mp4">
                        thank you video from Clean Water
                    </video>
                </div>
            </div>

            <button id="next-slide" class="rounded-full bg-gray-400 bg-opacity-75 p-3" aria-label="Next slide">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>
            </button>
        </div>
    </dialog>
</x-guest-layout>
