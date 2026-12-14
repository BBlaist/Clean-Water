// doing the stuff on the donation popup in js

//things that need to be done here:
//-going back to donate from payment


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
<button id="donation-donate-button" class="bg-cyan-500">Donate X one-time</button>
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
<button id="donation-payment-button" class="bg-cyan-500">Donate X one-time</button>
`
let pageThanksHTML = `
<h3>Thanks for contributing</h3>
<p>x bottles, x gram, x m2</p>
<p>project name</p>
`

//the set amounts per set amount button
const amounts = [5, 10, 25]

//the dialog element
let dialogElement = document.getElementById('donation-popup')
dialogElement.addEventListener('click', dialogHandler)

//current page
let currentPage = 'donate'
let pageElements = {
    //donate page
    type: document.getElementById('donation-type'),
    amount: {
        set: document.getElementById('donation-amount-set'),
        self: document.getElementById('donation-amount-self')
    },
    impact: document.getElementById('donation-impact'),
    project: document.getElementById('donation-project'),
    donateButton: document.getElementById('donation-donate-button'),
    //payment page
    name: document.getElementById('donation-name'),
    email: document.getElementById('donation-email'),
    paymentButton: document.getElementById('donation-payment-button')
    //thanks page
}
let inputs = {
    name: '',
    email: '',
    amount: '',
    project: ''
}

//the page handler
function switchPage(pageName) {
    // validateInputs()
    updateInputs()

    //if inputs are not valid don't switch
    switch (pageName) {
        case('donate'):
            //validate the existence of the values from this page
            if (inputs.name && inputs.email) {
                dialogElement.innerHTML = pageDonateHTML
                currentPage = pageName
            }
            break;
        case('payment'):
            //validate the existence of the values from this page
            if (inputs.amount && inputs.project) {
                dialogElement.innerHTML = pagePaymentHTML
                currentPage = pageName
            }
            break;
        case('thanks'):
            if (inputs.email && inputs.name) {
                dialogElement.innerHTML = pageThanksHTML
                currentPage = pageName
            }
            break;
        default:
            dialogElement.innerHTML = "something went wrong with the given pagename"
    }
    updatePageElements()
    writeInputs()
}

//the click handlers
function dialogHandler(e) {
    e.preventDefault()
    const tag = e.target.tagName
    console.log(tag)
    // console.log(tag)
    switch (tag) {
        case('BUTTON'):
            e.preventDefault()
            buttonHandler(e.target.id)
            break;
        case('P'): {
            e.preventDefault()
            buttonHandler(e.target.parentElement.id)
            break;
        }
        case('INPUT'):
            //deactivate the amount-set buttons
            if (e.target.id === 'donation-amount-self') {
                for (const button of pageElements.amount.set.children) {
                    button.classList.remove('active')
                }
                inputs.amount='';
            }
            break;
    }
}

//button handlers
function buttonHandler(id) {
    switch (id) {
        //the set amounts for the amount input
        case('donation-amount-set-button0'):
            inputButtonHandler(id)
            break;
        case('donation-amount-set-button1'):
            inputButtonHandler(id)
            break;
        case('donation-amount-set-button2'):
            inputButtonHandler(id)
            break;
        //going to payment page
        case('donation-donate-button'):
            switchPage('payment')
            break;
        case('donation-payment-button'):
            switchPage('thanks')
            break;
    }
}

//input button
function inputButtonHandler(id) {
    //change the active element
    console.log(pageElements.amount.set.children)
    for (const button of pageElements.amount.set.children) {
        button.classList.remove('active')
    }
    document.getElementById(id).classList.add('active')
    //change the input amount to the right amount based of the number in the id
    inputs.amount = amounts[id[id.length - 1]]
}


//page update functions
function updatePageElements() {
    pageElements = {
        //donate page
        type: document.getElementById('donation-type'),
        amount: {
            set: document.getElementById('donation-amount-set'),
            self: document.getElementById('donation-amount-self')
        },
        impact: document.getElementById('donation-impact'),
        project: document.getElementById('donation-project'),
        donateButton: document.getElementById('donation-donate-button'),
        //payment page
        name: document.getElementById('donation-name'),
        email: document.getElementById('donation-email'),
        paymentButton: document.getElementById('donation-payment-button')
        //thanks page
    }
}

function validateInputs() {
    console.log('validate inputs')

}

function updateInputs() {
    console.log('update inputs::')
    //donate page
    if (currentPage === 'donate') {
        //is the selffill filled and is it a number
        if (pageElements.amount.self.value !== '' && !Number.isNaN(Number(pageElements.amount.self.value))) {
            inputs.amount = pageElements.amount.self.value
        }
        if (pageElements.project.value) {
            inputs.project = pageElements.project.value
        }
    }

    //payment page
    if (currentPage === 'payment') {
        if (pageElements.name.value) {
            inputs.name = pageElements.name.value
        }
        if (pageElements.email.value) {
            inputs.email = pageElements.email.value
        }
    }
    //update localstorage
    localStorage.setItem('donation-inputs', inputs.toString())
}

function writeInputs() {
    console.log('writing inputs')
    //if amount is one of the set ones don't write to the input on the donate page
}

