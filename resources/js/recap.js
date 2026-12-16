import {initComparisons} from './image-slider.js';
import {toBlob} from 'html-to-image';

//------- constants -------
const recapDialog = document.querySelector('#recap-dialog');
const slides = [...document.querySelectorAll('.recap-slide')];
const nextButtons = document.querySelectorAll('.next-slide');
const previousButtons = document.querySelectorAll('.previous-slide');
let currentSlide = 0;
showSlide(0);    //show first slide
const shareBtn = document.querySelector('#share-impact');
const shareStatus = document.querySelector('#share-impact-status');
const shareDialog = document.querySelector('#shareDialog');
const shareSelectedSlides = document.querySelector('#share-selected-slides')
const closeShareDialog = document.querySelector('#closeShareDialog');
const output = document.querySelector("#output");
const slidePreviewUrls = [];
let files = [];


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
shareBtn?.addEventListener('click', () => openSelectShareModal());
closeShareDialog.addEventListener('click', () => {
    shareDialog.close();
})
shareDialog.addEventListener('close', () => {
    slidePreviewUrls.forEach((url) => URL.revokeObjectURL(url));
    slidePreviewUrls.length = 0;
    files = [];

    document.querySelectorAll('#imagesSelect label').forEach((label) => {
        label.remove();
    });
});
shareSelectedSlides.addEventListener('click', () => shareHandler());


//------- functions -------
function showSlide(index) {
    if (index < 0 || index >= slides.length) {
        return;
    }

    slides.forEach((slide, i) => {
        slide.classList.toggle('hidden', i !== index);
    });
    recapDialog.scrollTop = 0;
    currentSlide = index;
    initComparisons();
}

function keyNavHandler(e) {
    if (!recapDialog.open || shareDialog.open || e.defaultPrevented || e.target.closest('video')) {
        return;
    }

    if (e.key === 'ArrowRight') {
        showSlide(currentSlide + 1);
    } else if (e.key === 'ArrowLeft') {
        showSlide(currentSlide - 1);
    }
}

async function createSlideImages() {
    return Promise.all(slides.slice(0, 4).map(async (slide, index) => {
        const clone = slide.firstElementChild.cloneNode(true);
        const stagingArea = document.createElement('div');

        clone.querySelectorAll('video, .img-comp-slider').forEach((element) => element.remove());
        clone.querySelectorAll('img').forEach((image) => {
            image.dataset.sourceUrl = image.currentSrc || image.src;
        });
        stagingArea.style.position = 'fixed';
        stagingArea.style.left = '-10000px';
        stagingArea.append(clone);
        document.body.append(stagingArea);

        try {
            const blob = await toBlob(clone, {
                pixelRatio: 2,
                skipFonts: true,
                onImageErrorHandler: (event) => {
                    const image = event.target;
                    throw new Error(
                        `Image failed on slide ${index + 1}: ${image.alt || image.dataset.sourceUrl}`,
                    );
                },
            });

            if (!blob) {
                throw new Error(`Could not render slide ${index + 1}`);
            }

            return new File([blob], `slide-${index + 1}.png`, {
                type: 'image/png',
            });
        } finally {
            stagingArea.remove();
        }
    }));
}

async function openSelectShareModal() {
    try {
        files = await createSlideImages();
        const fieldset = document.querySelector('fieldset#imagesSelect');
        files.forEach((file, index) => {
            const label = document.createElement('label');
            const checkbox = document.createElement('input');
            const image = document.createElement('img');

            label.className = 'share-slide-card is-selected';
            checkbox.type = 'checkbox';
            checkbox.name = 'selected_slides';
            checkbox.value = String(index);
            checkbox.checked = true;
            checkbox.className = 'share-slide-checkbox';
            checkbox.setAttribute('aria-label', `Select slide ${index + 1}`);
            checkbox.addEventListener('change', () => {
                label.classList.toggle('is-selected', checkbox.checked);
            });

            const imageUrl = URL.createObjectURL(file);
            slidePreviewUrls.push(imageUrl);
            image.src = imageUrl;
            image.alt = `Slide ${index + 1}`;
            image.className = 'share-slide-image';

            label.append(checkbox, image);
            fieldset.appendChild(label);
        });

        shareDialog.showModal();
    } catch (error) {
        console.error('Could not create recap slide images.', error);
        shareStatus.textContent = 'We could not prepare the slides for sharing. Please try again.';
    }
}

async function shareHandler() {
    const selectedCheckboxes = [...document.querySelectorAll('#imagesSelect input[name="selected_slides"]:checked')];
    if (selectedCheckboxes.length === 0) {
        output.textContent = 'Select at least one slide to share.';
        return;
    }

    const selectedFiles = selectedCheckboxes.map((checkbox) => files[Number(checkbox.value)]);

    try {
        if (
            !navigator.share ||
            !navigator.canShare ||
            !navigator.canShare({ files: selectedFiles })
        ) {
            output.textContent = 'Sharing files is not supported in this browser or device.';
            return;
        }

        output.textContent = '';
        await navigator.share({
            files: selectedFiles,
            title: 'My Clean Water impact',
            text: 'Join me in helping clean our oceans! And check out your own ocean wrapped!',
            url: window.location.href,
        });
        shareStatus.textContent = 'Thanks for sharing!';
    } catch (error) {
        if (error instanceof DOMException && error.name === 'AbortError') {
            return;
        }

        console.error('Could not share the Clean Water impact.', error);
        output.textContent = 'We could not share your impact. Please try again.';
    }
}
