export function setupFlashToast() {
    const wrapper = document.getElementById('flash-toast');
    const box = wrapper?.querySelector('[data-flash-box]');
    const closeBtn = document.getElementById('flash-toast-close');

    if (!wrapper || !box) return;

    requestAnimationFrame(() => {
        box.classList.remove('opacity-0', '-translate-y-4');
        box.classList.add('opacity-100', 'translate-y-0');
    });

    const hide = () => {
        box.classList.add('opacity-0', '-translate-y-4');
        box.classList.remove('opacity-100', 'translate-y-0');

        setTimeout(() => {
            wrapper.classList.add('hidden');
        }, 300);
    };

    closeBtn?.addEventListener('click', hide);
    setTimeout(hide, 10000);
}
