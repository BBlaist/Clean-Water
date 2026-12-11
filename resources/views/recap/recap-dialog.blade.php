<dialog class="bg-transparent size-fit">
    <div class="flex items-start gap-2">
        <div class="recap-slide">
            @include('recap.slide-one')
        </div>
        <div class="recap-slide hidden">
            @include('recap.slide-two')
        </div>
        <div class="recap-slide hidden">
            @include('recap.slide-three')
        </div>
        <div class="recap-slide hidden">
            @include('recap.slide-four')
        </div>
        <div class="recap-slide hidden">
            @include('recap.slide-five')
        </div>
        <div class="recap-slide hidden">
            @include('recap.slide-six')
        </div>

        <button id="close-recap-dialog" class="text-lg text-white">X</button>
    </div>
</dialog>
