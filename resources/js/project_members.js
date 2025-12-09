export function setupMemberManagement() {
    const manageBtn = document.getElementById("manageMembersBtn");
    const addBtn = document.getElementById("addMemberBtn");
    const rows = document.querySelectorAll(".member-row");

    const currentUserId = document
        .querySelector('meta[name="user-id"]')
        .content;

    const projectId = document
        .querySelector('#removeMemberForm')
        .dataset.projectId;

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
            const promoteBtn = row.querySelector(".promoteBtn");

            const memberId = removeBtn.dataset.memberId;

            // Cannot remove or promote yourself
            if (memberId === currentUserId) {
                removeBtn.classList.add("hidden");
                promoteBtn.classList.add("hidden");
                return;
            }

            badge.classList.toggle("hidden", managementMode);
            removeBtn.classList.toggle("hidden", !managementMode);
            promoteBtn.classList.toggle("hidden", !managementMode);

            // PROMOTION LOGIC
            promoteBtn.onclick = () => {
                const form = document.createElement("form");
                form.method = "POST";
                form.action = `/projects/${projectId}/members/${memberId}/promote`;

                const csrf = document.querySelector('meta[name="csrf-token"]').content;
                form.innerHTML = `
                    <input type="hidden" name="_token" value="${csrf}">
                `;

                document.body.appendChild(form);
                form.submit();
            };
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
