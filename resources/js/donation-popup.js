// doing the stuff on the donation popup in js

//things that need to be done here:
//-going back to donate from payment

//replaced cursed html in string, with blade templates/partials
const popupContent = document.getElementById('donation-popup-content')

function renderPage(page) {
    const template = document.getElementById(`donation-${page}-template`)

    popupContent.replaceChildren(template.content.cloneNode(true))
    updatePageElements()
}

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
    frequency: 'once',
    project: '',
    method: ''
}


if (dialogElement.dataset.donationSuccess === '1') {
    currentPage = 'thanks';
    renderPage('thanks');
    dialogElement.showModal();
} else {
    renderPage('donate');
}

//the page handler
function switchPage(pageName) {
    updateInputs()

    //if inputs are not valid don't switch
    switch (pageName) {
        case('donate'):
            //validate the existence of the values from this page
            renderPage('donate')
            currentPage = pageName

            break;
        case('payment'):
            //validate the existence of the values from this page
            if (inputs.amount && inputs.project) {
                renderPage('payment')
                currentPage = pageName
            }
            break;
        case('thanks'):
            if (inputs.email && inputs.name) {
                renderPage('thanks')
                currentPage = pageName
            }
            break;
        default:
            dialogElement.innerHTML = "something went wrong with the given pagename"
    }
    writeInputs()
}

//the click handlers
function dialogHandler(e) {
    if (currentPage === 'thanks') {
        return
    }

    updateInputs()
    if (inputs.name !== '' && inputs.email !== '' && inputs.frequency !== '' && inputs.amount !== '' && inputs.project !== '' && inputs.method !== '') {
        document.getElementById('donation-payment-button').type = 'submit'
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
            break;
        case('donation-back-button'):
            switchPage('donate')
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

}

function writeInputs() {
    //if amount is one of the set ones don't write to the input on the donate page
    switch (currentPage) {
        case('donate'):
            pageElements.name.value = inputs.name
            pageElements.email.value = inputs.email
            pageElements.method.value = inputs.method
            pageElements.project.value = inputs.project
            pageElements.amount.self.value = amounts.includes(Number(inputs.amount)) ? '' : inputs.amount

            const selectedAmount = amounts.indexOf(Number(inputs.amount))
            for (const [index, button] of Array.from(pageElements.amount.set.children).entries()) {
                button.classList.toggle('active', index === selectedAmount)
            }

            pageElements.type.once.classList.toggle('active', inputs.frequency === 'once')
            pageElements.type.monthly.classList.toggle('active', inputs.frequency === 'monthly')

            break;
        case('payment'):
            document.getElementById('donation-amount').value = inputs.amount
            document.getElementById('donation-project').value = inputs.project
            document.getElementById('donation-frequency').value = inputs.frequency
            break;
        default:
            console.log("currentPage doesn't work")
    }
}
