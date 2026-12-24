// Penampil gambar Visual Archive, memakai <dialog> bawaan browser.
// Fokus terkunci, Esc menutup, dan fokus kembali ke gambar yang diklik secara otomatis.
const dialog = document.querySelector('[data-lightbox-dialog]');
const triggers = [...document.querySelectorAll('[data-lightbox]')];

if (dialog && triggers.length > 0 && typeof dialog.showModal === 'function') {
    const image = dialog.querySelector('[data-lightbox-image]');
    const title = dialog.querySelector('[data-lightbox-title]');
    const caption = dialog.querySelector('[data-lightbox-caption]');
    const credit = dialog.querySelector('[data-lightbox-credit]');
    const count = dialog.querySelector('[data-lightbox-count]');

    let index = 0;

    const show = (next) => {
        index = (next + triggers.length) % triggers.length;
        const trigger = triggers[index];

        image.src = trigger.href;
        image.alt = trigger.dataset.alt ?? '';
        title.textContent = trigger.dataset.title ?? '';
        caption.textContent = trigger.dataset.caption ?? '';
        credit.textContent = trigger.dataset.credit ?? '';
        count.textContent = `${index + 1} / ${triggers.length}`;
    };

    triggers.forEach((trigger, position) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            show(position);
            dialog.showModal();
        });
    });

    dialog.querySelector('[data-lightbox-prev]').addEventListener('click', () => show(index - 1));
    dialog.querySelector('[data-lightbox-next]').addEventListener('click', () => show(index + 1));

    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') show(index - 1);
        if (event.key === 'ArrowRight') show(index + 1);
    });

    // Klik di luar panel (pada latar belakang) menutup penampil
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });
}