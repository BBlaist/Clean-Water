<img class="cw-photo" src="{{ asset('images/recap/turtle.jpg') }}" alt="">
<div class="cw-copy">
    <p class="cw-kicker">Your {{ $recapYear }} impact</p>
    @if ($recapBottles > 0)
        <h2 id="cw-title-one">
            <span @class(['cw-number', 'cw-large-total' => $recapBottles >= 1000000])>{{ number_format($recapBottles) }}</span>
            {{ $recapBottles == 1 ? 'less plastic bottle' : 'fewer plastic bottles' }}<br>in our waters
        </h2>
    @else
        <h2 id="cw-title-one">Every donation counts</h2>
        <p>Support a project to see your impact here.</p>
    @endif
</div>
