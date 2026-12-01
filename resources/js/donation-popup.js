// doing the stuff on the donation popup in js

//the cursed html in variables
let pageDonateHTML = `
<input type="hidden" name="donation-step" value="donate">
<input type="hidden" name="donation-name">
<input type="hidden" name="donation-email">

<div id="donation-type" class="flex flex-row">
    <button>once</button> {{--should be active--}}
    <button>monthly</button>
</div>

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
<button class="bg-cyan-500">Donate X one-time</button>
`
let pagePaymentHTML = `
<input type="hidden" name="donation-step" value="payment">
<input type="hidden" name="donation-amount">
<input type="hidden" name="donation-project">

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
<button type="submit" class="bg-cyan-500">Donate X one-time</button>
`
let pageThanksHTML =`
<h3>Thanks for contributing</h3>
<p>x bottles, x gram, x m2</p>
<p>project name</p>
`

//the dialog element
let dialogElement = document.getElementById('donation-popup')

function switchPage(pageName){
    switch (pageName):
        case
    dialogElement.innerHTML =

}
