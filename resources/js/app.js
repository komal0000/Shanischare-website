// Sections fade up as they enter the screen. CSS hides them only when the `js` class is set.
const reveal = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
        if (e.isIntersecting) {
            e.target.classList.add('is-in');
            reveal.unobserve(e.target);
        }
    });
}, { rootMargin: '0px 0px -10% 0px' });
document.querySelectorAll('[data-reveal]').forEach((el) => reveal.observe(el));

// Home slider: fades to the next photo every 6 seconds; the bars jump to a photo.
document.querySelectorAll('[data-slider]').forEach((slider) => {
    const slides = slider.querySelectorAll('[data-slide]');
    const dots = slider.querySelectorAll('[data-dot]');
    const caption = slider.querySelector('[data-caption]');
    if (slides.length < 2) return;
    let current = 0;
    let timer;
    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((s, i) => s.classList.toggle('opacity-0', i !== current));
        dots.forEach((d, i) => d.setAttribute('aria-current', i === current));
        if (caption) caption.textContent = slides[current].querySelector('img').alt;
    };
    const play = () => {
        clearInterval(timer);
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => show(current + 1), 6000);
    };
    dots.forEach((dot) => dot.addEventListener('click', () => { show(+dot.dataset.dot); play(); }));
    show(0);
    play();
});

// Admission inquiry: shows the discount for the typed +2 GPA. Rows are [lowest, highest, rupees].
const inquiry = document.querySelector('[data-discounts]');
if (inquiry) {
    const rows = JSON.parse(inquiry.dataset.discounts).map((r) => r.map(Number));
    const out = inquiry.querySelector('[data-discount]');
    const gpa = inquiry.querySelector('[name="gpa"]');
    const show = () => {
        const value = parseFloat(gpa.value);
        if (Number.isNaN(value)) return (out.textContent = 'Type your GPA');
        if (value < 0 || value > 4) return (out.textContent = 'GPA goes from 0 to 4');
        const row = rows.find(([low, high]) => value >= low && value <= high);
        out.textContent = row ? `Rs ${row[2].toLocaleString('en-IN')} off` : 'No GPA discount, but ask about other scholarships';
    };
    gpa.addEventListener('input', show);
    show();
}

// Popup notice: once per day per notice.
const popup = document.getElementById('popup');
if (popup) {
    const key = `popup-${popup.dataset.popup}`;
    const today = new Date().toDateString();
    if (localStorage.getItem(key) !== today) {
        popup.showModal();
        localStorage.setItem(key, today);
    }
    popup.addEventListener('click', (e) => e.target === popup && popup.close());
}
