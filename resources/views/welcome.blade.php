<x-guest-layout>
    <header>
        <h1 class="text-red-500">Yearly recap</h1>
        <x-secondary-button id="open-recap-dialog">Open wrapped message</x-secondary-button>
    </header>

    <main>
        <h2>Hier komt jaaroverzicht voor Brandon</h2>
    </main>

    <dialog class="bg-transparent size-fit">
        <div class=" flex items-center gap-4">
            <button id="previous-slide"
                    class="rounded-full bg-gray-400 bg-opacity-75 px-4 py-3"
                    aria-label="Previous slide">
                &lt;-
            </button>

            <div class="relative">
                <button id="close-recap-dialog" class="absolute top-1 right-2 text-lg">X</button>

                <div class="recap-slide">
                    @include('recap.first-slide')
                </div>
                <div class="recap-slide hidden">
                    @include('recap.second-slide')
                </div>
                <div class="recap-slide hidden">
                    @include('recap.third-slide')
                </div>
            </div>

            <button id="next-slide"
                    class="rounded-full bg-gray-400 bg-opacity-75 px-4 py-3"
                    aria-label="Next slide">
                -&gt;
            </button>
        </div>
    </dialog>

</x-guest-layout>
