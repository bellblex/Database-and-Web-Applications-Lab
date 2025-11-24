import './bootstrap';
import { setupProjectModal } from './modal.js';
import { setupTaskModal } from './task_modal.js';


document.addEventListener('DOMContentLoaded', () => {
    setupProjectModal();
    setupTaskModal();
});
