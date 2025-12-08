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
