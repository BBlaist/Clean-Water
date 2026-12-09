// doing the stuff on the donation popup in js

//things that need to be done here:
//-going back to donate from payment


//the cursed html in variables, the place for styling too :3
let pageDonateHTML = `
<div id="donation-flow" class="flex flex-row">
    <h2 id="donation-flow-donate" class="active">Donate</h2>
    <h2 id="donation-flow-payment">Payment</h2>
</div>
<form action="" class="flex flex-col">
    <input type="hidden" name="donation-name" id="donation-name">
    <input type="hidden" name="donation-email" id="donation-email">
    <input type="hidden" name="donation-method" id="donation-method">

    <div id="donation-type" class="flex flex-row">
        <button type="button" id="donation-type-once" class="active">once</button>
        <button type="button" id="donation-type-monthly">monthly</button>
    </div>

    <label for="donation-amount-set">a set amount</label>
    <div id="donation-amount-set" class="flex flex-row">
        <button type="button" id="donation-amount-set-button0" class="bg-blue-50">
            <p>5,-</p>
            <p>x bottles</p>
        </button>
        <button type="button" id="donation-amount-set-button1" class="bg-blue-50">
            <p>10,-</p>
            <p>x bottles</p>
        </button>
        <button type="button" id="donation-amount-set-button2" class="bg-blue-50">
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
    <button type="button" id="donation-donate-button" class="bg-cyan-500">Donate X one-time</button>
</form>
`
let pagePaymentHTML = `
<div id="donation-flow" class="flex flex-row">
    <h2 id="donation-flow-donate">Donate</h2>
    <h2 id="donation-flow-payment" class="active">Payment</h2>
</div>
<form action="" class="flex flex-col">
    <input type="hidden" name="donation-frequency" id="donation-frequency">
    <input type="hidden" name="donation-amount" id="donation-amount">
    <input type="hidden" name="donation-project" id="donation-project">

    <label for="donation-name">Name</label>
    <input type="text" id="donation-name" name="donation-name">
    <label for="donation-email">Email</label>
    <input type="text" id="donation-email" name="donation-email">
    <label for="donation-method">Payment method</label>
    <div id="donation-method" class="flex flex-wrap">
        <button type="button" id="donation-method0" class="bg-blue-50 m-1 p-1">paymethod0</button>
        <button type="button" id="donation-method1" class="bg-blue-50 m-1 p-1">paymethod1</button>
        <button type="button" id="donation-method2" class="bg-blue-50 m-1 p-1">paymethod2</button>
        <button type="button" id="donation-method3" class="bg-blue-50 m-1 p-1">paymethod3</button>
    </div>
    <button type="button" id="donation-payment-button" class="bg-cyan-500">Donate X one-time</button>
</form>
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
    //flow parts
    flow: {
        parent: document.getElementById('donation-flow'),
        donate: document.getElementById('donation-flow-donate'),
        payment: document.getElementById('donation-flow-payment')
    },
    //donate page
    type: {
        parent: document.getElementById('donation-type'),
        once: document.getElementById('donation-type-once'),
        monthly: document.getElementById('donation-type-monthly')
    },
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
    method: document.getElementById('donation-method'),
    paymentButton: document.getElementById('donation-payment-button')
}
let inputs = {
    name: '',
    email: '',
    amount: '',
    frequency:'once',
    project: '',
    method: ''
}


dialogElement.innerHTML = pageDonateHTML
updatePageElements()

//the page handler
function switchPage(pageName) {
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
    updateInputs()
    if (inputs.name !==''&&inputs.email !==''&&inputs.frequency !== ''&&inputs.amount !==''&&inputs.project!==''&&inputs.method!==''){
        console.log('the inputs are there!!')
        document.getElementById('donation-payment-button').type ='submit'
    }
    const tag = e.target.tagName
    switch (tag) {
        case('BUTTON'):
            buttonHandler(e.target.id)
            break;
        case('P'): {
            buttonHandler(e.target.parentElement.id)
            console.log(e.target.parentElement.id)
            break;
        }
        case('INPUT'):
            //deactivate the amount-set buttons
            if (e.target.id === 'donation-amount-self') {
                for (const button of pageElements.amount.set.children) {
                    button.classList.remove('active')
                }
                inputs.amount = '';
            }
            break;
    }
}
//button handlers
function buttonHandler(id) {
    switch (id) {
        //the type: once or monthy
        case('donation-type-once'):
            radioButtonHandler(id)
            inputs.frequency = 'once'
            break;
        case('donation-type-monthly'):
            radioButtonHandler(id)
            inputs.frequency = 'monthly'
            break;
        //the set amounts for the amount input
        //change the input amount to the right amount based of the number in the id
        case('donation-amount-set-button0'):
            radioButtonHandler(id)
            inputs.amount = amounts[id[id.length - 1]]
            break;
        case('donation-amount-set-button1'):
            radioButtonHandler(id)
            inputs.amount = amounts[id[id.length - 1]]
            break;
        case('donation-amount-set-button2'):
            radioButtonHandler(id)
            inputs.amount = amounts[id[id.length - 1]]
            break;
        //payment method buttons
        case('donation-method0'):
            radioButtonHandler(id)
            inputs.method = 'method0'
            break;
        case('donation-method1'):
            radioButtonHandler(id)
            inputs.method = 'method1'
            break;
        case('donation-method2'):
            radioButtonHandler(id)
            inputs.method = 'method2'
            break;
        case('donation-method3'):
            radioButtonHandler(id)
            inputs.method = 'method3'
            break;
        //going to payment page
        case('donation-donate-button'):
            switchPage('payment')
            console.log(inputs)
            break;
        case('donation-payment-button'):
            // switchPage('thanks')
            console.log(inputs)
            break;
    }
}

function radioButtonHandler(id) {
    const button = document.getElementById(id)
    //remove the active
    for (const childButton of button.parentElement.children) {
        childButton.classList.remove('active')
    }
    //add active
    button.classList.add('active')
}

//page update functions
function updatePageElements() {
    pageElements = {
        //flow parts
        flow: {
            parent: document.getElementById('donation-flow'),
            donate: document.getElementById('donation-flow-donate'),
            payment: document.getElementById('donation-flow-payment')
        },
        //donate page
        type: {
            parent: document.getElementById('donation-type'),
            once: document.getElementById('donation-type-once'),
            monthly: document.getElementById('donation-type-monthly')
        },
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
        method: document.getElementById('donation-method'),
        paymentButton: document.getElementById('donation-payment-button')
    }
}

function updateInputs() {
    console.log('update inputs')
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
    inputs.name = document.getElementById('donation-name').value
    inputs.email= document.getElementById('donation-email').value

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
    switch(currentPage){
        case('donate'):
            pageElements.name.value
            pageElements.email.value
            pageElements.method.value
            document.getElementById('donation-name').value = inputs.name
            document.getElementById('donation-email').value = inputs.email
            document.getElementById('donation-method').value = inputs.method
            break;
        case('payment'):
            document.getElementById('donation-amount').value= inputs.amount
            document.getElementById('donation-project').value = inputs.project
            document.getElementById('donation-frequency').value = inputs.frequency
            break;
        default:
            console.log("currentPage doesn't work")
    }
}

