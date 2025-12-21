export function setupUsersPage() {
    const searchInput = document.getElementById('userSearch');
    const tableRows = Array.from(
        document.querySelectorAll('#usersTable tbody tr.user-row')
    );

    const modalUsername = document.getElementById('modalUsername');
    const modalEmail = document.getElementById('modalEmail');
    const modalSave = document.getElementById('modalSave');
    const modalCancel = document.getElementById('modalCancel');
    //const modalIsAdmin = document.getElementById('modalIsAdmin');

    if (
        !searchInput ||
        !modalUsername ||
        !modalEmail ||
        !modalSave ||
        !modalCancel ||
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
            //modalIsAdmin.checked = row.dataset.isAdmin === '1';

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

        const row = tableRows.find(r => r.dataset.id === selectedUserId);
        if (!row) return;

        row.dataset.username = data.username;
        row.dataset.email = data.email;

        row.cells[0].textContent = data.username;
        row.cells[1].textContent = data.email;

        if (window.close_admin_user_modal) {
            window.close_admin_user_modal();
        }
    })
    .catch(console.error);
});

}
