export function setupUsersPage() {
    const searchInput = document.getElementById('userSearch');
    const tableRows = Array.from(document.querySelectorAll('#usersTable tbody tr.user-row'));

    // Modal fields
    const modalUsername = document.getElementById('modalUsername');
    const modalEmail = document.getElementById('modalEmail');
    const modalSave = document.getElementById('modalSave');
    const modalCancel = document.getElementById('modalCancel');
    const modalIsAdmin = document.getElementById('modalIsAdmin');
    const modalBlockStatus = document.getElementById('modalBlockStatus');
    const modalBlockReason = document.getElementById('modalBlockReason');
    const modalBlockBtn = document.getElementById('modalBlock');
    const modalUnblockBtn = document.getElementById('modalUnblock');
    const modalDeleteBtn = document.getElementById('modalDelete');

    if (!searchInput || tableRows.length === 0 || !modalIsAdmin || !modalBlockStatus || !modalBlockReason || !modalBlockBtn || !modalUnblockBtn || !modalDeleteBtn) {
        console.warn('[admin_users] Required DOM elements not found, skipping setup.');
        return;
    }

    let selectedUserId = null;
    let selectedRow = null;

    const buildRoute = (template, userId) => template.replace('__USER__', userId);

    const openUserModal = (row) => {
        if (!row) return;

        selectedUserId = row.dataset.id;
        selectedRow = row;

        modalUsername.value = row.dataset.username;
        modalEmail.value = row.dataset.email;
        modalIsAdmin.checked = row.dataset.isAdmin === '1';
        updateBlockUI(row.dataset.blocked === '1', row.dataset.blockReason);

        if (window.open_admin_user_modal) {
            window.open_admin_user_modal();
        }
    };

    const updateBlockUI = (blocked, reason) => {
        modalBlockStatus.textContent = blocked ? 'Blocked' : 'Active';
        modalBlockStatus.className = blocked
            ? 'inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold bg-rose-50 text-rose-600'
            : 'inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold bg-emerald-50 text-emerald-600';

        modalBlockReason.value = reason || '';
        modalBlockBtn.disabled = blocked;
        modalUnblockBtn.disabled = !blocked;
    };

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
        const editBtn = row.querySelector('.edit-user-btn');

        if (editBtn) {
            editBtn.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();
                openUserModal(row);
            });
        }

        row.addEventListener('click', (event) => {
            if (event.target.closest('.edit-user-btn')) return;
            openUserModal(row);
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

    const showToast = (message, type = 'success') => {
        if (window.showFlashToast) {
            window.showFlashToast({ message, type });
        } else {
            console[type === 'error' ? 'error' : 'log'](message);
        }
    };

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
                    showToast(res.message || 'Não foi possível atualizar o utilizador.', 'error');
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
            showToast('Utilizador atualizado com sucesso.');
        })
        .catch(error => {
            console.error(error);
            showToast('Ocorreu um erro ao atualizar o utilizador.', 'error');
        });
    });

    // ===============================
    // BLOCK USER
    // ===============================
    modalBlockBtn.addEventListener('click', () => {
        // Precisa de um utilizador selecionado e de uma razão preenchida
        if (!selectedUserId) return;
        const reason = modalBlockReason.value.trim();
        if (!reason) {
            alert('Indica a razão do bloqueio.');
            return;
        }
        if (!window.blockUserRouteTemplate) {
            alert('Rota de bloqueio não definida.');
            return;
        }

        // Envia POST para a rota de bloqueio com razão e token CSRF
        fetch(buildRoute(window.blockUserRouteTemplate, selectedUserId), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken
            },
            body: JSON.stringify({ reason })
        })
            .then(res => res.json())
            .then(res => {
                if (!res.success) {
                    showToast(res.message || 'Não foi possível bloquear o utilizador.', 'error');
                    return;
                }
                // Atualiza modal e linha da tabela para estado "Blocked"
                updateBlockUI(true, res.block_reason);

                if (selectedRow) {
                    selectedRow.dataset.blocked = '1';
                    selectedRow.dataset.blockReason = res.block_reason || '';
                    const badge = selectedRow.cells[3]?.querySelector('span');
                    if (badge) {
                        badge.textContent = 'Blocked';
                        badge.className = 'bg-rose-50 text-rose-600 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold';
                    }
                }
                showToast('Utilizador bloqueado com sucesso.');
            })
            .catch(error => {
                console.error(error);
                showToast('Erro inesperado ao bloquear o utilizador.', 'error');
            });
    });

    // ===============================
    // UNBLOCK USER
    // ===============================
    modalUnblockBtn.addEventListener('click', () => {
        // Necessita de utilizador selecionado e rota de desbloqueio válida
        if (!selectedUserId) return;
        if (!window.unblockUserRouteTemplate) {
            alert('Rota de desbloqueio não definida.');
            return;
        }

        // Envia pedido POST de desbloqueio
        fetch(buildRoute(window.unblockUserRouteTemplate, selectedUserId), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken
            }
        })
            .then(res => res.json())
            .then(res => {
                if (!res.success) {
                    showToast(res.message || 'Não foi possível desbloquear o utilizador.', 'error');
                    return;
                }
                // Atualiza UI para ativo: limpa razão e volta a badge verde
                updateBlockUI(false, null);

                if (selectedRow) {
                    selectedRow.dataset.blocked = '0';
                    selectedRow.dataset.blockReason = '';
                    const badge = selectedRow.cells[3]?.querySelector('span');
                    if (badge) {
                        badge.textContent = 'Active';
                        badge.className = 'bg-emerald-50 text-emerald-600 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold';
                    }
                }
                showToast('Utilizador desbloqueado com sucesso.');
            })
            .catch(error => {
                console.error(error);
                showToast('Erro inesperado ao desbloquear o utilizador.', 'error');
            });
    });

    // ===============================
    // DELETE USER
    // ===============================
    modalDeleteBtn.addEventListener('click', () => {
        // Precisa de utilizador selecionado e rota de delete definida
        if (!selectedUserId) return;
        if (!window.deleteUserRouteTemplate) {
            alert('Rota de eliminação não definida.');
            return;
        }
        // Confirmação explícita antes de prosseguir
        const proceed = confirm('Tens a certeza que queres eliminar este utilizador?');
        if (!proceed) return;

        // Envia POST com override para DELETE (servidores podem bloquear DELETE direto)
        fetch(buildRoute(window.deleteUserRouteTemplate, selectedUserId), {
            method: 'POST', // some servers block DELETE; use method override
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken
            },
            body: JSON.stringify({ _method: 'DELETE' })
        })
            .then(res => res.json())
            .then(res => {
                if (!res.success) {
                    showToast(res.message || 'Não foi possível eliminar o utilizador.', 'error');
                    return;
                }
                if (selectedRow) {
                    selectedRow.remove();
                }
                if (window.close_admin_user_modal) {
                    window.close_admin_user_modal();
                }
                showToast('Conta eliminada com sucesso.');
            })
            .catch(error => {
                console.error(error);
                showToast('Erro inesperado ao eliminar o utilizador.', 'error');
            });
    });
}
