<section aria-labelledby="recap-crew-title"
         class="flex size-96 flex-col items-center gap-3 overflow-hidden rounded-xl
                bg-water-navy p-6 text-center text-white">
    <h2 id="recap-crew-title" class="text-2xl font-semibold leading-tight">
        A special message from our crew
    </h2>

    <video class="h-44 w-full rounded-xl border border-water-divider object-cover"
           controls playsinline
           aria-label="Thank-you message from the Clean Water crew">
        <source src="{{ asset('images/cleanwater_thank-you_video2.mp4') }}" type="video/mp4">
        Your browser does not support the video.
    </video>

    @include('recap.slide-navigation')
</section>
