import { initComparisons } from './image-slider.js';

const recapDialog = document.querySelector('dialog');
//opening dialog
document.querySelector('#open-recap-dialog').addEventListener('click', () => {
    recapDialog.showModal();
});
//closing dialog
document.querySelector('#close-recap-dialog').addEventListener('click', () => {
    recapDialog.close();
});

// -----slide navigation-----
const slides = [...document.querySelectorAll('.recap-slide')];
const nextButtons = document.querySelectorAll('.next-slide');
const previousButtons = document.querySelectorAll('.previous-slide');
let currentSlide = 0;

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

// click event listeners
nextButtons.forEach((button) => {
    button.addEventListener('click', () => showSlide(currentSlide + 1));
});
previousButtons.forEach((button) => {
    button.addEventListener('click', () => showSlide(currentSlide - 1));
});

document.querySelector('#share-impact').addEventListener('click', async () => {
    const shareData = {
        title: 'My Clean Water impact',
        text: 'Join me in helping clean our oceans!',
        url: window.location.href,
    };
    const status = document.querySelector('#share-impact-status');

    try {
        if (navigator.share) {
            await navigator.share(shareData);
            status.textContent = 'Thanks for sharing your impact!';
        } else if (navigator.clipboard) {
            await navigator.clipboard.writeText(`${shareData.text} ${shareData.url}`);
            status.textContent = 'Your impact link has been copied.';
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
});

// arrow keys event listeners
document.addEventListener('keydown', (event) => {
    if (!recapDialog.open) {
        return;
    }

    if (event.key === 'ArrowRight') {
        showSlide(currentSlide + 1);
    } else if (event.key === 'ArrowLeft') {
        showSlide(currentSlide - 1);
    }
});
//show first slide
showSlide(0);
