export function createModal({ modalId, openSelectors = [], closeSelectors = [] }) {
    const modal = document.getElementById(modalId);
    if (!modal) return;

    const open = () => {
        modal.classList.remove("hidden");
        modal.classList.add("flex");
        document.body.classList.add("overflow-hidden");
    };

    const close = () => {
        modal.classList.add("hidden");
        modal.classList.remove("flex");
        document.body.classList.remove("overflow-hidden");
    };

    // Public access if needed
    modal.open = open;
    modal.close = close;

    // Bind open buttons
    openSelectors.forEach(sel => {
        document.querySelectorAll(sel).forEach(btn => {
            btn.addEventListener("click", open);
        });
    });

    // Bind close buttons
    closeSelectors.forEach(sel => {
        document.querySelectorAll(sel).forEach(btn => {
            btn.addEventListener("click", close);
        });
    });

    // Close when clicking outside
    modal.addEventListener("click", e => {
        if (e.target === modal) close();
    });

    // Escape to close
    document.addEventListener("keydown", e => {
        if (e.key === "Escape") close();
    });

    return modal;
}
