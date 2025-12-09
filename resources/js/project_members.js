export function setupMemberManagement() {
    const manageBtn = document.getElementById("manageMembersBtn");
    const addBtn = document.getElementById("addMemberBtn");
    const rows = document.querySelectorAll(".member-row");

    const currentUserId = document.querySelector('meta[name="user-id"]').content;
    const projectId = document.querySelector('#removeMemberForm').dataset.projectId;

    let managementMode = false;

    if (!manageBtn) return;

    manageBtn.addEventListener("click", () => {
        managementMode = !managementMode;

        manageBtn.innerHTML = managementMode
            ? '<i class="bi bi-x-lg text-amber-600"></i> Sair de gestão'
            : '<i class="bi bi-gear-fill text-amber-600"></i> Gerir membros';

        addBtn.classList.toggle("hidden", !managementMode);

        rows.forEach(row => {
            const badge = row.querySelector(".role-badge");
            const removeBtn = row.querySelector(".removeMemberBtn");
            const promoteBtn = row.querySelector(".promoteMemberBtn");

            const memberId = row.dataset.memberId;

            if (memberId === currentUserId) {
                removeBtn.classList.add("hidden");
                promoteBtn.classList.add("hidden");
                return;
            }

            badge.classList.toggle("hidden", managementMode);
            removeBtn.classList.toggle("hidden", !managementMode);
            promoteBtn.classList.toggle("hidden", !managementMode);

            promoteBtn.addEventListener("click", () => {
                const modal = document.getElementById("make-coordinator-modal");
                const nameSpan = modal.querySelector("#promoteMemberName");
                const form = modal.querySelector("#promoteMemberForm");

                nameSpan.textContent = promoteBtn.dataset.memberName;
                form.action = `/projects/${projectId}/members/${promoteBtn.dataset.memberId}/promote`;
            });
        });
    });
}


export function setupRemoveMemberPopup() {
    const nameSpan = document.getElementById("removeMemberName");
    const form = document.getElementById("removeMemberForm");

    document.querySelectorAll(".removeMemberBtn").forEach(btn => {
        btn.addEventListener("click", () => {
            const userId = btn.dataset.memberId;
            const username = btn.dataset.memberName;

            nameSpan.textContent = username;

            form.action = `/projects/${form.dataset.projectId}/members/${userId}`;
        });
    });
}
