export function setupUsersPage() {
    const searchInput = document.getElementById('userSearch');
    const tableRows = Array.from(
        document.querySelectorAll('#usersTable tbody tr.user-row')
    );

    const modalUsername = document.getElementById('modalUsername');
    const modalEmail = document.getElementById('modalEmail');
    const modalSave = document.getElementById('modalSave');
    const modalCancel = document.getElementById('modalCancel');
    const modalIsAdmin = document.getElementById('modalIsAdmin');

    if (
        !searchInput ||
        !modalUsername ||
        !modalEmail ||
        !modalSave ||
        !modalCancel ||
        !modalIsAdmin ||
        tableRows.length === 0
    ) {
        return;
    }

    let selectedUserId = null;

    // ===============================
    // SEARCH FILTER
    // ===============================
    //
    searchInput.addEventListener('input', function () {
        const query = this.value.toLowerCase();

        tableRows.forEach(row => {
            const username = row.dataset.username.toLowerCase();
            const email = row.dataset.email.toLowerCase();

            const visible = username.includes(query) || email.includes(query);
            row.style.display = visible ? '' : 'none';
        });
    });

    // ===============================
    // OPEN MODAL WHEN CLICKING A USER ROW
    // ===============================
    tableRows.forEach(row => {
        row.addEventListener('click', () => {
            selectedUserId = row.dataset.id;

            modalUsername.value = row.dataset.username;
            modalEmail.value = row.dataset.email;
            modalIsAdmin.checked = row.dataset.isAdmin === '1';

            // use the generic modal system
            if (window.open_admin_user_modal) {
                window.open_admin_user_modal();
            }
        });
    });

    // ===============================
    // CANCEL (just close modal)
    // ===============================
    modalCancel.addEventListener('click', () => {
        if (window.close_admin_user_modal) {
            window.close_admin_user_modal();
        }
    });

    // ===============================
    // SAVE USER
    // ===============================
    modalSave.addEventListener('click', () => {
        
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
            if (!res.success) {
                alert("Failed to update user.");
                return;
            }

            // Update the table row
            const row = tableRows.find(r => r.dataset.id === selectedUserId);
            if (!row) return;

            row.dataset.username = data.username;
            row.dataset.email = data.email;
            row.dataset.isAdmin = res.is_admin ? '1' : '0';

            row.cells[0].textContent = data.username;
            row.cells[1].textContent = data.email;

            // admin badge update
            const badge = row.cells[2].querySelector('span');
            if (badge) {
                badge.textContent = res.is_admin ? 'Sim' : 'Não';
                badge.className = res.is_admin
                    ? 'bg-emerald-50 text-emerald-600 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold'
                    : 'bg-amber-50 text-amber-600 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold';
            }
            // Close modal using generic modal system
            if (window.close_admin_user_modal) {
                window.close_admin_user_modal();
            }
        })
        .catch(console.error);
    });
}
