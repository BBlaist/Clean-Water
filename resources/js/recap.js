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
const nextButton = document.querySelector('#next-slide');
const previousButton = document.querySelector('#previous-slide');
let currentSlide = 0;

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.toggle('hidden', i !== index);
    });
    currentSlide = index;
    previousButton.disabled = currentSlide === 0;
    nextButton.disabled = currentSlide === slides.length - 1;
}

nextButton.addEventListener('click' , () => showSlide(currentSlide + 1));
previousButton.addEventListener('click' , () => showSlide(currentSlide - 1));
