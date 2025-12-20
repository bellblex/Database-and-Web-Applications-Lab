import './bootstrap';
// import axios from 'axios';
// import './echo'; 
// import { setupRealtimeNotifications } from './notifications.js';
import { setupFlashToast } from './flash_toast.js';

import { setupModal } from './modal.js';
import { setupProjectSearch, setupFavoriteToggle, addMembersProject } from './projects.js';
import { setupUsersPage } from './admin_users.js';
import { setupTaskStatusUpdater } from './tasks.js';
import { setupTaskComments } from './task_comments.js';
import { setupTaskDependencies } from './task_dependencies.js';
import { setupDashboardSearch } from './dashboard_search.js';
import { setupProfileModal } from './profile_modal.js';
import { setupMemberManagement, setupRemoveMemberPopup, setupMemberSearch } from './project_members.js';
import { setupCalendar } from './calendar';
import { setupContextualHelp } from './contextual_help.js';
import { setupAdminActions } from './admin_actions.js';



console.log('VITE LOADED');

// axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const safeInit = (name, fn) => {
    try {
        fn();
        // console.log(`${name} initialized`);
    } catch (err) {
        console.error(`${name} failed`, err);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    console.log('Initializing DOM...');

    //Models
    safeInit('modal:create-project', () =>
        setupModal({
            modalId: 'create-modal',
            openSelector: '[data-open-modal="create-modal"]',
            closeSelector: '[data-close-modal]'
        })
    );

    safeInit('modal:admin-user', () =>
        setupModal({
            modalId: 'admin_user_modal',
            openSelector: '[data-open-modal="admin-user-modal"]',
            closeSelector: '[data-close-modal]',
            focusSelector: '[data-focus]',
            lockScroll: true
        })
    );

    safeInit('modal:admin-suspend', () =>
        setupModal({
            modalId: 'admin_suspend_modal',
            openSelector: '[data-open-modal="admin-suspend-modal"]',
            closeSelector: '[data-close-modal]',
            focusSelector: '#suspendReasonInput',
            lockScroll: true
        })
    );

    safeInit('modal:task', () =>
        setupModal({
            modalId: 'task-modal',
            openSelector: '[data-open-modal="task-modal"]',
            closeSelector: '[data-close-modal]',
            focusSelector: '[data-focus]',
            lockScroll: true
        })
    );

    safeInit('modal:task-edit', () =>   
        setupModal({
            modalId: 'task-edit-modal',
            openSelector: '[data-open-modal="task-edit-modal"]',
            closeSelector: '[data-close-modal]',
            focusSelector: '[name="name"]',
            lockScroll: true
        })
    );


    safeInit('modal:profile', () =>
        setupModal({
            modalId: 'profile-modal',
            openSelector: '[data-open-modal="profile-modal"]',
            closeSelector: '[data-close-modal]',
            focusSelector: '#profile-username',
        })
    );

    safeInit('modal:forum-topic', () =>
        setupModal({
            modalId: 'forum-topic-modal',
            openSelector: '[data-open-modal="forum-topic-modal"]',
            closeSelector: '[data-close-modal]',
            focusSelector: 'input[name="title"]'
        })
    );

    safeInit('modal:add-member', () =>
        setupModal({
            modalId: 'add-member-modal',
            openSelector: '[data-open-modal="add-member-modal"]',
            closeSelector: '[data-close-modal]',
            focusSelector: '#addMemberEmailInput'
        })
    );

    safeInit('modal:remove-member', () =>
        setupModal({
            modalId: 'remove-member-modal',
            openSelector: '[data-open-modal="remove-member-modal"]',
            closeSelector: '[data-close-modal]'
        })
    );

    safeInit('modal:make-coordinator', () =>
        setupModal({
            modalId: 'make-coordinator-modal',
            openSelector: '[data-open-modal="make-coordinator-modal"]',
            closeSelector: '[data-close-modal]'
        })
    );

    safeInit('modal:delete-task', () =>
        setupModal({
            modalId: 'delete-task-modal',
            openSelector: '[data-open-modal="delete-task-modal"]',
            closeSelector: '[data-close-modal]'
        })
    );

    safeInit('modal:profile-delete', () =>
        setupModal({
            modalId: 'profile_delete_confirmation',
            openSelector: '[data-open-modal="profile_delete_confirmation_modal"]',
            closeSelector: '[data-close-modal]',
            lockScroll: true
        })
    );
    
    safeInit('modal:admin-new-account', () =>
        setupModal({
            modalId: 'admin_new_account_modal',
            openSelector: '[data-open-modal="addNewAccount"]',
            closeSelector: '[data-close-modal]'
        })
    );



    safeInit('flash-toast', setupFlashToast);
    safeInit('tasks-status', setupTaskStatusUpdater);
    safeInit('task-comments', setupTaskComments);
    safeInit('task-dependencies', setupTaskDependencies);
    safeInit('users-page', setupUsersPage);
    safeInit('dashboard-search', setupDashboardSearch);
    safeInit('profile-modal-logic', setupProfileModal);
    safeInit('project-search', setupProjectSearch);
    safeInit('favorite-toggle', setupFavoriteToggle);
    safeInit('member-management', setupMemberManagement);
    safeInit('remove-member-popup', setupRemoveMemberPopup);
    safeInit('contextual-help', setupContextualHelp);
    safeInit('admin-actions', setupAdminActions);
    safeInit('member-search', setupMemberSearch);
    safeInit('calendar', setupCalendar);
});
