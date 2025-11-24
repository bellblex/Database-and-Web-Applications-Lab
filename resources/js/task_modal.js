export function setupTaskModal() {
    const modal = document.getElementById('task-modal');
    if (!modal) return;

    const modalCard = modal.querySelector('[data-task-modal-card]');
    const openButtons = document.querySelectorAll('[data-open-task-modal]');
    const closeButtons = document.querySelectorAll('[data-close-task-modal]');
    const titleInput = modal.querySelector('[data-task-modal-title]');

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

    modal.addEventListener('click', event => {
        if (event.target === modal) close();
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') close();
    });

    if (document.getElementById('task-modal-open-on-error')) {
        open();
    }

    document.querySelectorAll('[data-task-status]').forEach(select => {
        select.addEventListener('change', event => {
            const taskId = select.getAttribute('data-task-status');
            const form = document.querySelector(
                `[data-task-update-form="${taskId}"]`
            );

            if (!form) return;

            const input = form.querySelector('[name="status"]');
            if (input) input.value = select.value;

            form.submit();
        });
    });
}
