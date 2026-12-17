import '../css/recap.css';
import { toBlob } from 'html-to-image';
import medium from '../fonts/poppins/poppins-latin-500-normal.woff2?inline';
import semibold from '../fonts/poppins/poppins-latin-600-normal.woff2?inline';
import bold from '../fonts/poppins/poppins-latin-700-normal.woff2?inline';

const dialog = document.querySelector('#recap-dialog');
const slides = [...dialog.querySelectorAll('.recap-slide')];
const steps = [...dialog.querySelectorAll('.cw-steps span')];
const next = dialog.querySelector('.next-slide');
const back = dialog.querySelector('.previous-slide');
const share = dialog.querySelector('#share-impact');
const shareDialog = document.querySelector('#shareDialog');
const position = dialog.querySelector('#recap-position');
const close = dialog.querySelector('#close-recap-dialog');
const video = dialog.querySelector('video');
const comparison = dialog.querySelector('.cw-comparison');
const range = comparison?.querySelector('input');
let index = 0;
const play = dialog.querySelector('.cw-play');
play?.addEventListener('click', async () => {
    video.controls = true;
    play.hidden = true;
    video.focus({ preventScroll: true });
    try {
        await video.play();
    } catch {
        // Allow a retry if the visitor moved on before playback started.
        if (!video.error) {
            video.controls = false;
            play.hidden = false;
        }
    }
});

function showSlide(target) {
    if (!slides[target]) return;
    index = target;
    video?.pause();
    slides.forEach((slide, i) => { slide.hidden = i !== index; });
    steps.forEach((step, i) => step.classList.toggle('is-current', i === index));
    if (next) {
        back.hidden = index === 0;
        next.hidden = index === slides.length - 1;
        share.hidden = !next.hidden;
        if (document.activeElement?.hidden) (next.hidden ? share : next).focus();
    }
    dialog.scrollTop = 0;
    position.textContent = 'Slide ' + (index + 1) + ' of ' + slides.length + '. ' +
        slides[index].querySelector('h2').innerText.trim();
}

document.querySelector('#open-recap-dialog').addEventListener('click', () => {
    showSlide(0);
    dialog.showModal();
});
close.addEventListener('click', () => dialog.close());
dialog.addEventListener('close', () => video?.pause());
next?.addEventListener('click', () => showSlide(index + 1));
back?.addEventListener('click', () => showSlide(index - 1));
dialog.addEventListener('keydown', (event) => {
    if (event.defaultPrevented || event.target.closest('video, input') || shareDialog?.open) return;
    if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
        event.preventDefault();
        showSlide(index + (event.key === 'ArrowRight' ? 1 : -1));
    }
});

range?.addEventListener('input', () => {
    comparison.style.setProperty('--split', range.value + '%');
    range.setAttribute('aria-valuetext', range.value + '% before');
});

// An unavailable project upload should not break the rest of the recap.
const fallback = dialog.querySelector('.cw-four > img')?.src;
dialog.querySelectorAll('[data-project-image]').forEach((image) => {
    const recover = () => { if (image.src !== fallback) image.src = fallback; };
    image.addEventListener('error', recover, { once: true });
    if (image.complete && !image.naturalWidth) recover();
});

// Embed the site's own Poppins files. No third-party stylesheet access is needed.
const fontEmbedCSS = [medium, semibold, bold].map((url, i) =>
    '@font-face{font-family:Poppins;font-weight:' + (500 + i * 100) +
    ';src:url("' + url + '") format("woff2");}'
).join('');

async function exportSlide(slide, number) {
    const stage = document.createElement('div');
    stage.className = 'cw-export';
    stage.inert = true;
    const frame = document.createElement('div');
    frame.className = 'cw-frame';
    const copy = slide.cloneNode(true);
    copy.hidden = false;
    copy.removeAttribute('aria-labelledby');
    copy.querySelectorAll('[id]').forEach(el => el.removeAttribute('id'));
    copy.querySelectorAll('[data-interactive], input, .cw-handle').forEach(el => el.remove());
    // Still images always show both sides, even if the viewer dragged to an edge.
    copy.querySelector('.cw-comparison')?.style.removeProperty('--split');
    frame.append(copy);
    stage.append(frame);
    document.body.append(stage);
    try {
        await Promise.all([...copy.querySelectorAll('img')].map(img => img.decode()));
        await document.fonts.ready;
        const blob = await toBlob(frame, { pixelRatio: 2, fontEmbedCSS });
        if (!blob) throw new Error('Empty image for slide ' + number);
        return new File([blob], 'slide-' + number + '.png', { type: 'image/png' });
    } finally {
        stage.remove();
    }
}

if (shareDialog) {
    const picker = shareDialog.querySelector('#imagesSelect');
    const count = shareDialog.querySelector('#cw-count');
    const output = shareDialog.querySelector('#cw-share-message');
    const downloads = shareDialog.querySelector('#cw-downloads');
    const submit = shareDialog.querySelector('#share-selected-slides');
    const status = dialog.querySelector('#share-impact-status');
    const labels = ['Your impact', 'Your top project', 'Before and after', 'Your projects'];
    let items = [];
    let generation = 0;

    function clearPreviews() {
        items.forEach(item => URL.revokeObjectURL(item.url));
        items = [];
        picker.replaceChildren();
        downloads.replaceChildren();
        output.textContent = '';
    }

    function selected() {
        return items.filter(item => item.checkbox.checked);
    }

    function showDownloads(selection, message) {
        output.textContent = message;
        downloads.replaceChildren(...selection.map(item => {
            const link = document.createElement('a');
            link.href = item.url;
            link.download = item.file.name;
            link.textContent = item.label + ' ↓';
            return link;
        }));
    }

    function updateSelection() {
        const selection = selected();
        count.textContent = selection.length + ' selected';
        submit.disabled = !selection.length;
        downloads.replaceChildren();
        output.textContent = selection.length ? '' : 'Select at least one slide.';
        submit.hidden = false;
        if (selection.length && !(navigator.share && navigator.canShare?.({ files: selection.map(i => i.file) }))) {
            submit.hidden = true;
            showDownloads(selection, 'Sharing is unavailable here. Download the selected images instead.');
        }
    }

    function addPreview(file, i) {
        const label = document.createElement('label');
        label.className = 'cw-choice';
        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.checked = true;
        checkbox.name = 'selected_slides';
        checkbox.setAttribute('aria-label', 'Select ' + labels[i]);
        const image = new Image();
        image.alt = '';
        image.src = URL.createObjectURL(file);
        items.push({ file, checkbox, url: image.src, label: labels[i] });
        label.append(checkbox, image);
        picker.append(label);
    }

    share.addEventListener('click', async () => {
        const run = ++generation;
        share.disabled = true;
        status.textContent = 'Preparing slides…';
        try {
            // Render one at a time to bound memory use on phones.
            for (const [i, slide] of slides.slice(0, 4).entries()) {
                const file = await exportSlide(slide, i + 1);
                if (run !== generation) return;
                addPreview(file, i);
            }
            updateSelection();
            status.textContent = '';
            share.disabled = false;
            share.focus({ preventScroll: true });
            shareDialog.showModal();
        } catch (error) {
            if (run !== generation) return;
            clearPreviews();
            status.textContent = 'Could not prepare the slides. Please try again.';
            console.error('Recap export failed', error);
        } finally {
            if (run === generation) share.disabled = false;
        }
    });

    function cancelExport() {
        generation++;
        clearPreviews();
        share.disabled = false;
        status.textContent = '';
    }
    dialog.addEventListener('close', cancelExport);
    back.addEventListener('click', cancelExport);
    dialog.addEventListener('keydown', () => { if (share.hidden && share.disabled) cancelExport(); });
    picker.addEventListener('change', updateSelection);
    shareDialog.querySelectorAll('#closeShareDialog, #cw-cancel').forEach(button =>
        button.addEventListener('click', () => shareDialog.close()));
    shareDialog.addEventListener('close', clearPreviews);
    submit.addEventListener('click', async () => {
        const selection = selected();
        if (!selection.length) return;
        try {
            await navigator.share({ files: selection.map(item => item.file), title: 'My CleanWater impact' });
            shareDialog.close();
            status.textContent = 'Thanks for sharing!';
        } catch (error) {
            if (error.name !== 'AbortError') {
                showDownloads(selection, 'Could not open sharing. Download your slides below.');
            }
        }
    });
}
