export function setupUsersPage() {
    const searchInput = document.getElementById('userSearch');
    const tableRows = Array.from(document.querySelectorAll('#usersTable tbody tr.user-row'));
    const modal = document.getElementById('userModal');
    const modalUsername = document.getElementById('modalUsername');
    const modalEmail = document.getElementById('modalEmail');
    const modalCancel = document.getElementById('modalCancel');
    const modalSave = document.getElementById('modalSave');
    const modalIsAdmin = document.getElementById('modalIsAdmin');

    if (!searchInput || !modal || tableRows.length === 0 || !modalIsAdmin) return;

    let selectedUserId = null;

    // Search filter
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        tableRows.forEach(row => {
            const username = row.dataset.username.toLowerCase();
            const email = row.dataset.email.toLowerCase();
            row.style.display = username.includes(query) || email.includes(query) ? '' : 'none';
        });
    });

    // Open modal
    tableRows.forEach(row => {
        row.addEventListener('click', function() {
            selectedUserId = this.dataset.id;
            modalUsername.value = this.dataset.username;
            modalEmail.value = this.dataset.email;
            modalIsAdmin.checked = this.dataset.isAdmin === '1';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    // Cancel
    modalCancel.addEventListener('click', function() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    // Save
    modalSave.addEventListener('click', function() {
        const data = {
            id: selectedUserId,
            username: modalUsername.value,
            email: modalEmail.value,
            is_admin: modalIsAdmin.checked ? 1 : 0,
        };

        fetch(window.updateUserRoute, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(res => {
            if(res.success) {
                const row = tableRows.find(r => r.dataset.id === selectedUserId);
                if (!row) return;

                row.dataset.username = data.username;
                row.dataset.email = data.email;
                row.dataset.isAdmin = res.is_admin ? '1' : '0';

                row.cells[0].textContent = data.username;
                row.cells[1].textContent = data.email;

                const badge = row.cells[2].querySelector('span');
                if (badge) {
                    badge.textContent = res.is_admin ? 'Yes' : 'No';
                    badge.className = res.is_admin
                        ? 'bg-emerald-50 text-emerald-600 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold'
                        : 'bg-amber-50 text-amber-600 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold';
                }

                modal.classList.add('hidden');
                modal.classList.remove('flex');
            } else {
                alert('Failed to update user.');
            }
        })
        .catch(console.error);
    });
}
