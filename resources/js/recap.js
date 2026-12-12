import { initComparisons } from './image-slider.js';


//------- constants -------
const recapDialog = document.querySelector('dialog');
const slides = [...document.querySelectorAll('.recap-slide')];
const nextButtons = document.querySelectorAll('.next-slide');
const previousButtons = document.querySelectorAll('.previous-slide');
let currentSlide = 0;
showSlide(0);    //show first slide


//------- event listeners -------
document.querySelector('#open-recap-dialog').addEventListener('click', () => {
    recapDialog.showModal();
});
document.querySelector('#close-recap-dialog').addEventListener('click', () => {
    recapDialog.close();
});
nextButtons.forEach((button) => {
    button.addEventListener('click', () => showSlide(currentSlide + 1));
});
previousButtons.forEach((button) => {
    button.addEventListener('click', () => showSlide(currentSlide - 1));
});
document.addEventListener('keydown', (e) => keyNavHandler(e));
document.querySelector('#share-impact').addEventListener('click',  () => shareHandler());


//------- functions -------
function showSlide(index) {
    if (index < 0 || index >= slides.length) {
        return;
    }

    slides.forEach((slide, i) => {
        slide.classList.toggle('hidden', i !== index);
    });
    currentSlide = index;
    initComparisons();
}

function keyNavHandler(e) {
    if (!recapDialog.open) {
        return;
    }

    if (e.key === 'ArrowRight') {
        showSlide(currentSlide + 1);
    } else if (e.key === 'ArrowLeft') {
        showSlide(currentSlide - 1);
    }
}

async function shareHandler() {
    const shareData = {
        title: 'My Clean Water impact',
        text: 'Join me in helping clean our oceans!',
        files: [],
    };
    const status = document.querySelector('#share-impact-status');

    try {
        if (navigator.share) {
            await navigator.share(shareData);
            status.textContent = 'Thanks for sharing!';
        } else {
            status.textContent = 'Sharing is not supported in this browser.';
        }
    } catch (error) {
        if (error instanceof DOMException && error.name === 'AbortError') {
            return;
        }

        console.error('Could not share the Clean Water impact.', error);
        status.textContent = 'We could not share your impact. Please try again.';
    }
}
