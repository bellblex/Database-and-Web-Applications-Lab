
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('memberEmailInput');
    const list = document.getElementById('memberList');
    const hidden = document.getElementById('members');
    const addBtn = document.getElementById('addMemberBtn');

    let members = [];

    function updateHiddenInput() {
        hidden.value = JSON.stringify(members);
    }

    function renderList() {
        list.innerHTML = '';
        members.forEach((email, index) => {
            const li = document.createElement('li');
            li.className = "flex justify-between items-center rounded-xl border px-4 py-2";

            li.innerHTML = `
                <span>${email}</span>
                <button type="button" data-index="${index}" class="text-rose-500 hover:text-rose-700">
                    Remover
                </button>
            `;

            li.querySelector('button').addEventListener('click', function () {
                members.splice(index, 1);
                renderList();
                updateHiddenInput();
            });

            list.appendChild(li);
        });
    }

    addBtn.addEventListener('click', function () {
        const email = input.value.trim();
        if (email !== "" && !members.includes(email)) {
            members.push(email);
            renderList();
            updateHiddenInput();
            input.value = "";
        }
    });
});

