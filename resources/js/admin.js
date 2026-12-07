import 'trix';

// Images go in the image field, not inside the text.
document.addEventListener('trix-file-accept', (e) => e.preventDefault());

// Ask before deleting.
document.addEventListener('submit', (e) => {
    const message = e.target.dataset.confirm;
    if (message && !confirm(message)) e.preventDefault();
});

// Show a preview of a chosen image before saving.
document.addEventListener('change', (e) => {
    const input = e.target;
    const preview = input.dataset.preview && document.getElementById(input.dataset.preview);
    if (!preview || !input.files?.[0]) return;
    preview.src = URL.createObjectURL(input.files[0]);
    preview.hidden = false;
});
