export function setupProjectModal() {
    const modal = document.getElementById('create-project-modal');
    if (!modal) return;

    const open = () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    const btn = document.getElementById('open-project-btn');
    if (btn) btn.addEventListener('click', open);

    modal.addEventListener('click', e => {
        if (e.target === modal) close();
    });
}
