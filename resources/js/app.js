import './bootstrap';
import { setupProjectModal } from './modal.js';
import { setupTaskStatusUpdater } from './task_status.js';
import { addMembersProject } from './project_create.js';
import { setupUsersPage } from './admin_modal.js';
import { setupCoordinatorAssignment } from './task_create.js';
import { setupTaskModal } from './task_create.js';

document.addEventListener('DOMContentLoaded', () => {
    setupProjectModal();
    setupTaskStatusUpdater();
    addMembersProject();
    setupUsersPage();
    setupTaskModal();
    setupCoordinatorAssignment();
});
