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

    window.openCreateProjectModal = open;
    window.closeCreateProjectModal = close;

    modal.addEventListener('click', event => {
        if (event.target === modal) close();
    });
}
