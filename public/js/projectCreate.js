export function addMembersProject() {
console.log("hey");
const openBtn = document.getElementById('open-project-btn');
const modal = document.getElementById('create-project-modal');


if (!openBtn || !modal) return;

let members = [];

const memberInput = modal.querySelector('#memberEmailInput');
const memberList = modal.querySelector('#memberList');
const hiddenMembers = modal.querySelector('#members');

if (!memberInput || !memberList || !hiddenMembers) return;

function updateHiddenInput() {
    hiddenMembers.value = JSON.stringify(members);
}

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

modal.addEventListener('click', (e) => {
    if (e.target && e.target.id === 'addMemberBtn') {
        const email = memberInput.value.trim();
        if (email && !members.includes(email)) {
            members.push(email);
            renderMembers();
            updateHiddenInput();
            memberInput.value = '';
        }
    }
});


}
