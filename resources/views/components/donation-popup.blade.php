<?php
//donate, payment, thanks
$donationStep = 'donate'
?>

<dialog id="donation-popup" class="bg-blue-200 px-20 py-5">
    <div id="donation-flow" class="flex flex-row">
        <h2>Donate</h2>
        <h2>Payment</h2>
    </div>
    <form action="" class="flex flex-col">
        @switch($donationStep)
            {{--these are to store data--}}
            @case('payment')
                <input type="hidden" name="donation-step" value="payment">
                <input type="hidden" name="donation-amount">
                <input type="hidden" name="donation-project">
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
                    <button id="donation-amount-set-button0" class="bg-blue-50 mx-1">
                        <p>5,-</p>
                        <p>x bottles</p>
                    </button>
                    <button id="donation-amount-set-button1" class="bg-blue-50 mx-1">
                        <p>10,-</p>
                        <p>x bottles</p>
                    </button>
                    <button id="donation-amount-set-button2" class="bg-blue-50 mx-1">
                        <p>25,-</p>
                        <p>x bottles</p>
                    </button>
                </div>
                <label for="donation-amount-self"> a self-set amount</label>
                <input type="text" name="donation-amount" id="donation-amount-self" class="bg-blue-50">

                {{--        impact box has the project option too--}}
                <label for="donation-impact">impact</label>
                <div id="donation-impact" class="bg-blue-50">
                    <p>x bottles, x gram, x m2</p>
                    <p>project name, image, short description</p>
                    <select name="donation-project" id="donation-project">
                        <option value="project-1">project 1</option>
                        <option value="project-2">project 2</option>
                        <option value="project-3">project 3</option>
                    </select>
                </div>
                <button id="donation-donate-button" class="bg-cyan-500">Donate X one-time</button>
                @break
            @case('payment')
                <label for="donation-name">Name</label>
                <input type="text" id="donation-name" name="donation-name">
                <label for="donation-email">Email</label>
                <input type="text" id="donation-email" name="donation-email">
                <label for="donation-payment-method">Payment method</label>
                <div class="flex flex-wrap">
                    <button>paymethod</button>
                    <button>paymethod</button>
                    <button>paymethod</button>
                    <button>paymethod</button>

                    <button>paymethod</button>
                    <button>paymethod</button>
                    <button>paymethod</button>
                    <button>paymethod</button>
                </div>
                <button id="donation-payment-button" class="bg-cyan-500">paid</button>
                @break
            @case('thanks')
                <h3>Thanks for contributing</h3>
                <p>x bottles, x gram, x m2</p>
                <p>project name</p>
                @break
            @default
                <h3>something went wrong with the $donationStep: {{$donationStep}}</h3>
        @endswitch
    </form>
    @vite(['resources/js/donation-popup.js','resources/css/donation-popup.css'])
</dialog>
