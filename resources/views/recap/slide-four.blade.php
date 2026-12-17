<img class="cw-photo" src="{{ asset('images/recap/river.jpg') }}" alt="">
<div class="cw-copy">
    <p class="cw-kicker">{{ count($recapProjects) === 1 ? 'Your project' : 'Your top projects' }}</p>
    <h2 id="cw-title-four">Where you made a difference</h2>
</div>
<ul class="cw-projects">
    @foreach ($recapProjects as $item)
        <li>
            <img src="{{ asset($item['project']->image_path ?: 'images/recap/river.jpg') }}" data-project-image alt="">
            <div class="min-w-0">
                <h3>{{ $item['project']->name }}</h3>
                <p>{{ number_format($item['bottles']) }} bottles removed</p>
            </div>
        </li>
    @endforeach
</ul>
