export function setupMemberManagement() {
    const manageBtn = document.getElementById("manageMembersBtn");
    const addBtn = document.getElementById("addMemberBtn");
    const rows = document.querySelectorAll(".member-row");
    let managementMode = false;

    if (!manageBtn) return;

    manageBtn.addEventListener("click", () => {
        managementMode = !managementMode;

        // Toggle button text
        manageBtn.innerHTML = managementMode
            ? '<i class="bi bi-x-lg text-amber-600"></i> Sair da gestão'
            : '<i class="bi bi-gear-fill text-amber-600"></i> Gerir membros';

        // Show/hide "add new member"
        addBtn.classList.toggle("hidden", !managementMode);

        // Toggle each row UI
        rows.forEach(row => {
            const badge = row.querySelector(".role-badge");
            const removeBtn = row.querySelector(".removeMemberBtn");

            badge.classList.toggle("hidden", managementMode);
            removeBtn.classList.toggle("hidden", !managementMode);
        });
    });
}
