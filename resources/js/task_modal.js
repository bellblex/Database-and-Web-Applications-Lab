export function setupTaskModal() {
    const modal = document.getElementById('task-modal');
    if (!modal) return;

    const titleInput = modal.querySelector('[data-task-modal-title]');
    const openButtons = document.querySelectorAll('[data-open-task-modal]');
    const closeButtons = document.querySelectorAll('[data-close-task-modal]');

    const open = () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        setTimeout(() => titleInput?.focus(), 50);
    };

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    window.openTaskModal = open;
    window.closeTaskModal = close;

    openButtons.forEach(btn => btn.addEventListener('click', open));
    closeButtons.forEach(btn => btn.addEventListener('click', close));

    modal.addEventListener('click', e => {
        if (e.target === modal) close();
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') close();
    });

    if (document.getElementById('task-modal-open-on-error')) {
        open();
    }
}
