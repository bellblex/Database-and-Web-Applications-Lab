import { addMembersProject } from "./projects.js";

export function setupMemberManagement() {
    const manageBtn = document.getElementById("manageMembersBtn");
    const addBtn = document.getElementById("addMemberBtn");
    const rows = document.querySelectorAll(".member-row");
    let managementMode = false;

    if (!manageBtn) return;

    manageBtn.addEventListener("click", () => {
        managementMode = !managementMode;

        manageBtn.innerHTML = managementMode
            ? '<i class="bi bi-x-lg text-amber-600"></i> Sair da gestão'
            : '<i class="bi bi-gear-fill text-amber-600"></i> Gerir membros';

        addBtn.classList.toggle("hidden", !managementMode);

        rows.forEach(row => {
            const badge = row.querySelector(".role-badge");
            const removeBtn = row.querySelector(".removeMemberBtn");

            badge.classList.toggle("hidden", managementMode);
            removeBtn.classList.toggle("hidden", !managementMode);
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
