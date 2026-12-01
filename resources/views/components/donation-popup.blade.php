<?php
if (!$_POST['donation-step']) {
    $donationStep = 'donate'
    } else {
    $donationStep = $_POST['donation-step']
    }
?>

<dialog id="donation-popup" class="bg-blue-200 px-20 py-5">
    <div id="donation-flow" class="flex flex-row">
        <h2>Donate</h2>
        <h2>Payment</h2>
    </div>
    <form action="">
        @switch($donationStep)
            {{--these are to store data--}}
            @case('payment')
                <input type="hidden" name="donation-step" value="payment">
                <input type="hidden" name="donation-amount" value="5.00">
                <input type="hidden" name="donation-project" value="project-1">
                @break
            @case('donate')
                <input type="hidden" name="donation-step" value="donate">
                <input type="hidden" name="donation-name">
                <input type="hidden" name="donation-email">
                @break
        @endswitch
        @switch($donationStep)
            @case('donate')
                {{--       radio idea--}}
                <div id="donation-type" class="flex flex-row">
                    <button>once</button> {{--should be active--}}
                    <button>monthly</button>
                </div>
                {{--        radio + regular input--}}
                <label for="donation-amount-set">a set amount</label>
                <div id="donation-amount-set" class="flex flex-row">
                    <button class="bg-blue-50">
                        <p>5,-</p>
                        <p>x bottles</p>
                    </button>
                    <button class="bg-blue-50">
                        <p>10,-</p>
                        <p>x bottles</p>
                    </button>
                    <button class="bg-blue-50">
                        <p>25,-</p>
                        <p>x bottles</p>
                    </button>
                </div>
                <label for="donation-amount-self"> a self-set amount</label>
                <input type="text" name="donation-amount" id="donation-amount-self" class="bg-blue-50">

                {{--        impact box has the project option too--}}
                <label for="impact">impact</label>
                <div id="donation-impact" class="bg-blue-50">
                    <p>x bottles, x gram, x m2</p>
                    <p>project name, image, short description</p>
                    <select name="donation-project" id="donation-project">
                        <option value="project-1">project 1</option>
                        <option value="project-2">project 2</option>
                        <option value="project-3">project 3</option>
                    </select>
                </div>
                <button type="submit" class="bg-cyan-500">Donate X one-time</button>
                @break
            @case('payment')

                @break
            @default
                <h3>something went wrong with the $donationStep: {{$donationStep}}</h3>
        @endswitch
    </form>
</dialog>
