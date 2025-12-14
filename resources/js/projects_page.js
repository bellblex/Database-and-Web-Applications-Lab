export function setupProjectsPage() {
    console.log('setupProjectsPage WORKING');

    const input = document.querySelector("[data-project-search]");
    const gridContainer = document.querySelector("#projectsGrid");
    const gridInner = document.querySelector("#projectsGrid .grid");
    const emptyState = document.querySelector("#emptyState");

    if (!input || !gridContainer || !gridInner || !emptyState) {
        console.error('Faltam elementos');
        return;
    }

    console.log('elementos encontrados');

    const originalHTML = gridInner.innerHTML;
    let debounceId;

    input.addEventListener("input", () => {
        clearTimeout(debounceId);

        debounceId = setTimeout(() => {
            const query = input.value.trim();

            if (!query) {
                gridInner.innerHTML = originalHTML;
                emptyState.classList.add("hidden");
                gridContainer.classList.remove("hidden");
                return;
            }

            fetch(`/search/projects?search=${encodeURIComponent(query)}`, {
                headers: { "X-Requested-With": "XMLHttpRequest" }
            })
                .then(res => res.text())
                .then(html => {
                    if (html.trim() === "") {
                        gridContainer.classList.add("hidden");
                        emptyState.classList.remove("hidden");
                    } else {
                        gridInner.innerHTML = html;
                        emptyState.classList.add("hidden");
                        gridContainer.classList.remove("hidden");
                    }
                });
        }, 300);
    });

    document.addEventListener("click", async (e) => {
        const btn = e.target.closest(".favorite-btn");
        if (!btn) return;

        const projectId = btn.dataset.projectId;

        const res = await fetch(`/projects/${projectId}/favorite`, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    ?.content,
                "Accept": "application/json"
            }
        });

        const data = await res.json();

        if (data.success) {
            btn.innerHTML = data.is_favorite
                ? `<i class="bi bi-heart-fill text-pink-500 text-xl"></i>`
                : `<i class="bi bi-heart text-slate-400 text-xl"></i>`;
        }
    });
}
