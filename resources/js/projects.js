
export function setupProjectSearch() {
    const input = document.querySelector("[data-project-search]");
    const gridContainer = document.querySelector("#projectsGrid");
    const gridInner = document.querySelector("#projectsGrid .grid");
    const emptyState = document.querySelector("#emptyState");

    if (!input || !gridContainer || !gridInner || !emptyState) {
        return;
    }

    console.log('Project search initialized');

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
                })
                .catch(err => console.error('Search error:', err));
        }, 300);
    });
}

/**
 * Setup Favorite Toggle
 * Handles favoriting/unfavoriting projects with event delegation
 */
export function setupFavoriteToggle() {
    console.log('Favorite toggle initialized');

    document.addEventListener("click", async (e) => {
        const btn = e.target.closest(".favorite-btn");
        if (!btn) return;

        const projectId = btn.dataset.projectId;
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        if (!csrfToken) {
            console.error('CSRF token not found');
            return;
        }

        try {
            const res = await fetch(`/projects/${projectId}/favorite`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json"
                }
            });

            const data = await res.json();

            if (data.success) {
                btn.innerHTML = data.is_favorite
                    ? `<i class="bi bi-heart-fill text-pink-500 text-xl"></i>`
                    : `<i class="bi bi-heart text-slate-400 text-xl"></i>`;
            }
        } catch (err) {
            console.error('Favorite toggle error:', err);
        }
    });
}

export function addMembersProject({
    modalId,
    inputId,
    listId,
    hiddenId,
    addBtnId
}) {
    const modal = document.getElementById(modalId);
    if (!modal) return;

    const memberInput = modal.querySelector(`#${inputId}`);
    const memberList = modal.querySelector(`#${listId}`);
    const hiddenMembers = modal.querySelector(`#${hiddenId}`);
    const addBtn = modal.querySelector(`#${addBtnId}`);

    if (!memberInput || !memberList || !hiddenMembers || !addBtn) {
        console.error("Missing selectors in addMembersProject()", {modalId});
        return;
    }

    let members = [];

    function updateHiddenInput() {
        hiddenMembers.value = JSON.stringify(members);
    }

    function renderMembers() {
        memberList.innerHTML = "";
        members.forEach((email, index) => {
            const li = document.createElement("li");
            li.className = "flex justify-between items-center rounded-xl border px-4 py-2";
            li.innerHTML = `
                <span>${email}</span>
                <button type="button" class="text-rose-500 hover:text-rose-700">Remover</button>
            `;
            li.querySelector("button").addEventListener("click", () => {
                members.splice(index, 1);
                renderMembers();
                updateHiddenInput();
            });
            memberList.appendChild(li);
        });
    }

    addBtn.addEventListener("click", () => {
        const email = memberInput.value.trim();
        if (!email || members.includes(email)) return;

        members.push(email);
        renderMembers();
        updateHiddenInput();
        memberInput.value = "";
    });

    memberInput.addEventListener("keydown", e => {
        if (e.key === "Enter") {
            e.preventDefault();
            addBtn.click();
        }
    });
}
