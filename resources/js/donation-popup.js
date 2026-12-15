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

// The success message belongs to the last donation, not the next one.
dialogElement.addEventListener('close', () => {
    if (currentPage === 'thanks') {
        currentPage = 'donate'
        renderPage('donate')
    }
})

popupContent.addEventListener('submit', event => {
    if (currentPage === 'donate') {
        event.preventDefault()
        switchPage('payment')
    } else if (currentPage === 'payment') {
        if (pageElements.paymentButton.disabled) {
            event.preventDefault()
            return
        }
        pageElements.paymentButton.disabled = true
    }
})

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
            pageElements.amount.self.required = !inputs.amount
            if (!pageElements.amount.self.reportValidity() || !inputs.project) {
                return
            }
            if (inputs.amount) {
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
    const button = e.target.closest('button')
    if (button) {
        buttonHandler(button.id)
        return
    }
    if (e.target.id === 'donation-amount-self') {
        for (const choice of pageElements.amount.set.children) {
            choice.classList.remove('active')
        }
        inputs.amount = pageElements.amount.self.value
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
        case 'donation-amount-set-button0':
        case 'donation-amount-set-button1':
        case 'donation-amount-set-button2':
            radioButtonHandler(id)
            pageElements.amount.self.value = ''
            pageElements.amount.self.required = false
            inputs.amount = amounts[id.at(-1)]
            break;
        case 'donation-method0':
        case 'donation-method1':
        case 'donation-method2':
        case 'donation-method3':
            radioButtonHandler(id)
            inputs.method = id
            pageElements.paymentButton.disabled = false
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
        if (!pageElements.amount.set.querySelector('.active') || pageElements.amount.self.value !== '') {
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
            if (inputs.name) pageElements.name.value = inputs.name
            if (inputs.email) pageElements.email.value = inputs.email
            if (inputs.method) {
                radioButtonHandler(inputs.method)
                pageElements.paymentButton.disabled = false
            }
            break;
        default:
            console.log("currentPage doesn't work")
    }
}
