<section
    class="bg-ocean relative flex size-96 flex-col items-center gap-4 overflow-hidden rounded-3xl bg-cover bg-center px-6 py-7 text-center text-white">
    <div class="space-y-2">
        <h2 class="text-2xl font-bold leading-tight">A special message from our crew</h2>
{{--        <p class="text-sm">Here’s a thank-you from the people behind the cleanups.</p>--}}
    </div>

    <video class="h-52 w-64 rounded-xl object-cover shadow-lg" controls playsinline
        aria-label="Thank-you message from the Clean Water crew">
        <source src="{{ asset('images/cleanwater_thank-you_video2.mp4') }}" type="video/mp4">
        Your browser does not support the video.
    </video>

    @include('recap.slide-navigation')
</section>
