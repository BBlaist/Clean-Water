<?php
//donate, payment, thanks
$donationStep = 'donate'
?>

<dialog id="donation-popup" class="bg-blue-200 px-20 py-5">
    <div id="donation-flow" class="flex flex-row">
        <h2 id="donation-flow-donate" class="active">Donate</h2>
        <h2 id="donation-flow-payment">Payment</h2>
    </div>
    <form action="" class="flex flex-col">
        <input type="hidden" name="donation-step" value="donate">
        <input type="hidden" name="donation-name">
        <input type="hidden" name="donation-email">

        <div id="donation-type" class="flex flex-row">
            <button id="donation-type-once" class="active">once</button>
            <button id="donation-type-monthly">monthly</button>
        </div>

        <label for="donation-amount-set">a set amount</label>
        <div id="donation-amount-set" class="flex flex-row">
            <button id="donation-amount-set-button0" class="bg-blue-50">
                <p>5,-</p>
                <p>x bottles</p>
            </button>
            <button id="donation-amount-set-button1" class="bg-blue-50">
                <p>10,-</p>
                <p>x bottles</p>
            </button>
            <button id="donation-amount-set-button2" class="bg-blue-50">
                <p>25,-</p>
                <p>x bottles</p>
            </button>
        </div>
        <label for="donation-amount-self"> a self-set amount</label>
        <input type="text" name="donation-amount" id="donation-amount-self" class="bg-blue-50">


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
        <button id="donation-donate-button" class="bg-cyan-500">Donate X one-time</button>

    </form>
    @vite(['resources/js/donation-popup.js','resources/css/donation-popup.css'])
</dialog>
