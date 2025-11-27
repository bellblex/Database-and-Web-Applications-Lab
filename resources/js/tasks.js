export function setupCoordinatorAssignment() {
    const modal = document.querySelector('#task-modal');
    if (!modal) return;
    let responsibles = [];
    let assignees = [];
    const responsibleInput = modal.querySelector('#taskResponsibleInput');
    const responsibleList = modal.querySelector('#responsibleList');
    const hiddenResponsibles = modal.querySelector('#responsiblesField');
    const assigneeInput = modal.querySelector('#taskAssigneeInput');
    const assigneeList = modal.querySelector('#assigneeList');
    const hiddenAssignees = modal.querySelector('#assigneesField');
    if (!responsibleInput || !responsibleList || !hiddenResponsibles ||
        !assigneeInput || !assigneeList || !hiddenAssignees) return;
    // RENDER LIST (shared)
    function render(list, values, hiddenField) {
        list.innerHTML = '';
        values.forEach((email, index) => {
            const li = document.createElement('li');
            li.className = "flex justify-between items-center rounded-xl border border-slate-200 px-4 py-2 bg-white shadow-sm";
            li.innerHTML = `
                <span class="text-sm text-slate-900">${email}</span>
                <button type="button" class="text-rose-500 hover:text-rose-700">Remover</button>
            `;
            li.querySelector('button').addEventListener('click', () => {
                values.splice(index, 1);
                render(list, values, hiddenField);
            });
            list.appendChild(li);
        });
        hiddenField.value = JSON.stringify(values);
    }
    modal.addEventListener('click', (e) => {
        // ADD RESPONSIBLE
        if (e.target.id === 'addResponsibleBtn') {
            const email = responsibleInput.value.trim();
            if (email && !responsibles.includes(email)) {
                responsibles.push(email);
                render(responsibleList, responsibles, hiddenResponsibles);
                responsibleInput.value = '';
            }
        }
        // ADD ASSIGNEE
        if (e.target.id === 'addAssigneeBtn') {
            const email = assigneeInput.value.trim();
            if (email && !assignees.includes(email)) {
                assignees.push(email);
                render(assigneeList, assignees, hiddenAssignees);
                assigneeInput.value = '';
            }
        }
    });
}



export function setupTaskStatusUpdater() {
    document.querySelectorAll('[data-task-status]').forEach(select => {
        select.addEventListener('change', () => {
            const id = select.getAttribute('data-task-status');
            const form = document.querySelector(`[data-task-update-form="${id}"]`);

            if (!form) return;

            const input = form.querySelector('[name="status"]');
            if (input) {
                input.value = select.value;
            }

            form.submit();
        });
    });
}
