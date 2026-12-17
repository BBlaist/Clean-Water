<img class="cw-photo" src="{{ asset($topProject['project']->image_path ?: 'images/recap/river.jpg') }}"
     data-project-image alt="">
<div class="cw-copy">
    <p class="cw-kicker">Your top project</p>
    <h2 id="cw-title-two">{{ $topProject['project']->name }}</h2>
    <p>{{ $topProject['percent'] }}% of your donations went to this project.</p>
</div>
<p class="cw-community">Together, our community removed <strong>{{ number_format($communityBottles) }}</strong> bottles.</p>
