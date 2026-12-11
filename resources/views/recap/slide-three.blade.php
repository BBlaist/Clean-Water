<section
    class="bg-clearwater relative flex size-96 flex-col items-center gap-3 overflow-hidden rounded-3xl bg-cover bg-center px-5 py-6 text-white">
    <h2 class="text-2xl font-bold">Before &amp; After</h2>
    <p class="text-sm">See the difference your support makes</p>

    <div class="relative mt-2 h-56 w-full overflow-hidden rounded-xl">
        <img class="absolute inset-0 block h-full w-full object-cover"
            src="{{ asset('images/cleanup-before.jpg') }}" alt="Polluted coast before the cleanup">
        <div class="img-comp-overlay absolute inset-0 overflow-hidden">
            <img class="block h-full w-full object-cover"
                src="{{ asset('images/cleanup-after.jpg') }}" alt="Cleaned coast after the cleanup">
        </div>
    </div>

    @include('recap.slide-navigation')
</section>
