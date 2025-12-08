import './bootstrap';
import { setupModal } from './modal.js';
import { addMembersProject } from './projects.js';
import { setupUsersPage } from './admin_users.js';
import { setupCoordinatorAssignment, setupTaskStatusUpdater } from './tasks.js';
import { setupDashboardSearch } from './dashboard_search.js';
import { setupProfileModal } from './profile_modal.js';



document.addEventListener('DOMContentLoaded', () => {
    //Models
    // Generic modals for project creation, any modal using the default IDs
    setupModal({
        modalId: 'create-modal',
        openSelector: '[data-open-modal="create-modal"]',
        closeSelector: '[data-close-modal]'
    });

    // admin modal
    setupModal({
        modalId: 'admin_user_modal',
        openSelector: '[data-open-modal="admin-modal"]',
        closeSelector: '[data-close-modal]',
        focusSelector: '[data-focus]',
        lockScroll: true
    });

    //model for task creation
    setupModal({
        modalId: 'task-modal',
        openSelector: '[data-open-modal="task-modal"]',
        closeSelector: '[data-close-modal]',
        focusSelector: '[data-focus]',
        lockScroll: true
    });

    //model for profile edit
    setupModal({
        modalId: "profile-modal",
        openSelector: '[data-open-modal="profile-modal"]',
        closeSelector: "[data-close-modal]",
        focusSelector: "#profile-username",
    });

    //adding members logic
    addMembersProject();
    //adding members (responsible & assign) logic -> only coordinator
    setupCoordinatorAssignment();
    //change status automatically
    setupTaskStatusUpdater();
    //editing users
    setupUsersPage();
    
    setupDashboardSearch();
    
    //logic for modal
    setupProfileModal();
   
});
