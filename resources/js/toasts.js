export function setupToast({
    toastId,
    boxSelector,
    closeSelector,
    messageSelector = null,
    autoShow = false,
    autoHide = true,
    hideDelay = 10000,
}) {
    const wrapper = document.getElementById(toastId);
    const box = wrapper?.querySelector(boxSelector);
    const closeBtn = wrapper?.querySelector(closeSelector);
    const messageEl = messageSelector
        ? wrapper?.querySelector(messageSelector)
        : null;

    if (!wrapper || !box) return;

    let hideTimeout = null;

    function show(message = null) {
        if (messageEl && message !== null) {
            messageEl.textContent = message;
        }

        wrapper.classList.remove('hidden');
        box.classList.remove('-translate-y-4', 'opacity-0');
        box.classList.add('translate-y-0', 'opacity-100');

        clearTimeout(hideTimeout);
        if (autoHide) {
            hideTimeout = setTimeout(hide, hideDelay);
        }
    }

    function hide() {
        box.classList.add('-translate-y-4', 'opacity-0');
        box.classList.remove('translate-y-0', 'opacity-100');

        setTimeout(() => {
            wrapper.classList.add('hidden');
        }, 300);
    }

    // close button
    closeBtn?.addEventListener('click', hide);

    // optional auto-show (flash toast case)
    if (autoShow) {
        requestAnimationFrame(() => show());
    }

    // expose programmatic trigger (optional, clean)
    wrapper.__toast = { show, hide };
}

export function mountToasts() {
    const root = document.getElementById("toast-root");
    if (!root) return;

    ['notification-toast', 'flash-toast'].forEach(id => {
        const el = document.getElementById(id);
        if (el && !root.contains(el)) root.appendChild(el);
    });
}
