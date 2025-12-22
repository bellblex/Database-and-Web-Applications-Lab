import './bootstrap';
import axios from 'axios';
import './echo'; 
import { setupRealtimeNotifications } from './notifications.js';
import { setupToast, mountToasts } from './toasts.js';
import { setupModal } from './modal.js';
import { setupProjectTags, setupTaskTagSelection } from './tag.js';
import { setupProjectSearch, setupFavoriteToggle, addMembersProject } from './projects.js';
import { setupUsersPage } from './admin_users.js';
import { setupTaskStatusUpdater } from './tasks.js';
import { setupDashboardSearch } from './dashboard_search.js';
import { setupProfileModal } from './profile_modal.js';
import { setupMemberManagement, setupRemoveMemberPopup, setupMemberProfileView  } from './project_members.js';
import { setupCalendar } from './calendar';
import { initSidebarMobile } from './sidebar_mobile.js';


console.log('VITE LOADED');

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

//this function fixes the ordering problem of when inicializer crashes and stops the rest from working
function safeInit(name, fn) {
    try {
        fn();
        console.log(`${name} initialized`);
    } catch (err) {
        console.error(`${name} failed`, err);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    console.log('Initializing DOM...');

    // MODALS
    safeInit('Create modal', () =>
        setupModal({
            modalId: 'create-modal',
            openSelector: '[data-open-modal="create-modal"]',
            closeSelector: '[data-close-modal]'
        })
    );

    // admin modal
    safeInit('Admin modal', () =>
        setupModal({
            modalId: 'admin_user_modal',
            openSelector: '[data-open-modal="admin-modal"]',
            closeSelector: '[data-close-modal]',
            focusSelector: '[data-focus]',
            lockScroll: true
        })
    );

    // model for task creation
    safeInit('Task modal', () =>
        setupModal({
            modalId: 'task-modal',
            openSelector: '[data-open-modal="task-modal"]',
            closeSelector: '[data-close-modal]',
            focusSelector: '[data-focus]',
            lockScroll: true
        })
    );

    // model for profile edit
    safeInit('Profile modal', () =>
        setupModal({
            modalId: "profile-modal",
            openSelector: '[data-open-modal="profile-modal"]',
            closeSelector: "[data-close-modal]",
            focusSelector: "#profile-username",
        })
    );

    // models for members page
    // add member
    safeInit('Add member modal', () =>
        setupModal({
            modalId: 'add-member-modal',
            openSelector: '[data-open-modal="add-member-modal"]',
            closeSelector: '[data-close-modal]',
            focusSelector: '#addMemberEmailInput'
        })
    );
    //add member via email
    safeInit('Add member modal', () =>
        setupModal({
            modalId: 'invite-member-modal',
            openSelector: '#inviteByEmailBtn',
            closeSelector: '[data-close-modal]',
            focusSelector: 'input[name="email"]'
        })
    );

    // remove member
    safeInit('Remove member modal', () =>
        setupModal({
            modalId: 'remove-member-modal',
            openSelector: '[data-open-modal="remove-member-modal"]',
            closeSelector: '[data-close-modal]'
        })
    );

    safeInit('Make coordinator modal', () =>
        setupModal({
            modalId: 'make-coordinator-modal',
            openSelector: '[data-open-modal="make-coordinator-modal"]',
            closeSelector: '[data-close-modal]'
        })
    );

    // adding members logic
    safeInit('Add members (create modal)', () =>
        addMembersProject({
            modalId: "create-modal",
            inputId: "memberEmailInput",
            listId: "memberList",
            hiddenId: "members",
            addBtnId: "addMemberBtn"
        })
    );

    // Add members after project is created
    safeInit('Add members (add-member modal)', () =>
        addMembersProject({
            modalId: "add-member-modal",
            inputId: "addMemberEmailInput",
            listId: "addMemberList",
            hiddenId: "addMembersHidden",
            addBtnId: "addMemberToListBtn"
        })
    );

    // delete task modal
    safeInit('Delete task modal', () =>
        setupModal({
            modalId: 'delete-task-modal',
            openSelector: '[data-open-modal="delete-task-modal"]',
            closeSelector: '[data-close-modal]'
        })
    );

    safeInit('Delete User', () =>
    setupModal({
        modalId:'profile_delete_confirmation',
        openSelector: '[data-open-modal="profile_delete_confirmation_modal"]',
        closeSelector: "[data-close-modal]",
        lockScroll:true
    })
    );

    safeInit('Admin New Account Modal', () =>
        setupModal({
        modalId: 'admin_new_account_modal',
        openSelector: '[data-open-modal="addNewAccount"]',
        closeSelector: '[data-close-modal]'
    })
    );

    safeInit('Profile Member Modal', () =>
    setupModal({
        modalId: 'user-profile-modal',
        openSelector: '[data-open-user-profile]',
        closeSelector: '[data-close-modal]',
        lockScroll: true
    })
    );

    safeInit('Profile Member Modal', () =>
        initSidebarMobile({
        openBtnId: "openSidebar",
        closeBtnId: "closeSidebar",
        closeOnLinkClick: true,
    }));

    safeInit('Profile modal', setupProfileModal);

    //SEARCH
    safeInit('Dashboard search', setupDashboardSearch);
    safeInit('Project search', setupProjectSearch);
    
    //CALENDAR
    safeInit('Calendar', setupCalendar);

    //TAGS
    safeInit('Project Tags', setupProjectTags);
    safeInit('setupTaskTagSelection', setupTaskTagSelection);

    //NOTIFICATIONS
    safeInit('Mount toasts', mountToasts);
    safeInit('setupRealtimeNotifications', setupRealtimeNotifications);
    safeInit('Notification toast', () =>
    setupToast({
            toastId: 'notification-toast',
            boxSelector: '[data-toast-box]',
            closeSelector: '#notification-toast-close',
            messageSelector: '#notification-toast-message',
            autoHide: true,
            hideDelay: 10000,
        })
    );

    safeInit('Flash toast', () =>
        setupToast({
            toastId: 'flash-toast',
            boxSelector: '[data-flash-box]',
            closeSelector: '#flash-toast-close',
            autoShow: true,
            autoHide: true,
            hideDelay: 10000,
        })
    );


    //OTHERS 
    safeInit('Users page', setupUsersPage);
    safeInit('Task status updater', setupTaskStatusUpdater);
    safeInit('Favorite toggle', setupFavoriteToggle);
    safeInit('Member management', setupMemberManagement);
    safeInit('Remove member popup', setupRemoveMemberPopup);
    safeInit('Member Profile View', setupMemberProfileView);
});
