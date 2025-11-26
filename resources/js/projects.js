export function addMembersProject({
    modalId = 'create-modal',
    addBtnId = 'addMemberBtn'
} = {}) {
    const modal = document.getElementById(modalId);
    const addBtn = document.getElementById(addBtnId);

    if (!modal || !addBtn) return;

    const memberInput = modal.querySelector('#memberEmailInput');
    const memberList = modal.querySelector('#memberList');
    const hiddenMembers = modal.querySelector('#members');

    if (!memberInput || !memberList || !hiddenMembers) return;

    let members = [];

    // Update hidden input whenever members change
    function updateHiddenInput() {
        hiddenMembers.value = JSON.stringify(members);
    }

    // Render members in the list
    function renderMembers() {
        memberList.innerHTML = '';
        members.forEach((email, index) => {
            const li = document.createElement('li');
            li.className = "flex justify-between items-center rounded-xl border px-4 py-2";
            li.innerHTML = `
                <span>${email}</span>
                <button type="button" class="text-rose-500 hover:text-rose-700">Remover</button>
            `;
            li.querySelector('button').addEventListener('click', () => {
                members.splice(index, 1);
                renderMembers();
                updateHiddenInput();
            });
            memberList.appendChild(li);
        });
    }

    // Add email to members array when "Adicionar" button is clicked
    addBtn.addEventListener('click', () => {
        const email = memberInput.value.trim();
        if (!email) return;

        // Avoid duplicates
        if (!members.includes(email)) {
            members.push(email);
            renderMembers();
            updateHiddenInput();
            memberInput.value = '';
        }
    });

    // Optional: pressing Enter inside input also adds member
    memberInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            addBtn.click();
        }
    });
}
