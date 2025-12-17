import axios from 'axios';

export function setupTagsModal({
    modalId = 'tags-modal',
    openSelector = '[data-open-modal="tags-modal"]',
    closeSelector = '[data-close-modal]',
    listId = 'existingTags',
    inputSelector = 'input[name="tag_name"]'
} = {}) {
    const modal = document.getElementById(modalId);
    if (!modal) return;

    const openButtons = document.querySelectorAll(openSelector);
    const closeButtons = document.querySelectorAll(closeSelector);
    const input = modal.querySelector(inputSelector);
    const tagList = document.getElementById(listId);

    const open = (projectId) => {
        if (!projectId) return console.error('projectId is required');
        modal.dataset.projectId = projectId;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        loadTags(projectId);

        if (input) input.focus();
    };

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    openButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const projectId = btn.dataset.projectId; 
            open(projectId);
        });
    });

    closeButtons.forEach(btn => btn.addEventListener('click', close));
    modal.addEventListener('click', e => { if (e.target === modal) close(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });

    async function loadTags(projectId) {
        try {
            const res = await axios.get('/tags', { params: { project_id: projectId } });
            const tags = res.data;
            tagList.innerHTML = '';

            if (tags.length === 0) {
                tagList.innerHTML = '<li class="text-sm text-gray-500">Nenhuma tag para este projeto.</li>';
                return;
            }

            tags.forEach(tag => {
                const li = document.createElement('li');
                li.className = 'flex justify-between items-center';
                li.innerHTML = `
                    <span>${tag.name}</span>
                    <button data-id="${tag.tag_id}" class="text-red-500 text-sm">Delete</button>
                `;
                li.querySelector('button').addEventListener('click', async () => {
                    await axios.delete(`/tags/${tag.tag_id}`);
                    loadTags(projectId);
                });
                tagList.appendChild(li);
            });
        } catch (err) {
            console.error('Failed to load tags', err);
        }
    }

    modal.querySelector('form')?.addEventListener('submit', async e => {
        e.preventDefault();
        const name = input.value.trim();
        const projectId = modal.dataset.projectId;
        if (!name || !projectId) return;

        try {
            await axios.post('/tags', { name, project_id: projectId });
            input.value = '';
            loadTags(projectId);
        } catch (err) {
            console.error('Failed to add tag', err);
        }
    });

    return { open, close };
}
export function setupTaskTags() {
    document.querySelectorAll('[data-task-id]').forEach(container => {
        const taskId = container.dataset.taskId;
        const tagForm = container.querySelector('.add-task-tag-form');
        const tagInput = tagForm?.querySelector('input[name="tag_name"]');
        const tagList = container.querySelector('.task-tags-list');

        if (!tagForm || !tagInput || !tagList) return; // precaucao

        const addTagToList = (tag) => {
            const li = document.createElement('li');
            li.className = 'flex justify-between items-center';
            li.innerHTML = `
                <span>${tag.name}</span>
                <button data-id="${tag.tag_id}" class="text-red-500 text-sm delete-tag-btn">Delete</button>
            `;
            li.querySelector('button').addEventListener('click', deleteTag);
            tagList.appendChild(li);
        };

        const deleteTag = (e) => {
            const btn = e.currentTarget;
            const tagId = btn.dataset.id;

            axios.delete(`/tags/task/${tagId}`, { params: { task_id: taskId } })
                .then(() => btn.closest('li').remove())
                .catch(err => console.error('Failed to remove tag', err));
        };

        tagList.querySelectorAll('.delete-tag-btn').forEach(btn => {
            btn.addEventListener('click', deleteTag);
        });

        tagForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = tagInput.value.trim();
            if (!name) return;

            try {
                const res = await axios.post('/tags/task', { task_id: taskId, name });
                addTagToList(res.data);
                tagInput.value = '';
            } catch (err) {
                console.error('Failed to add tag', err);
            }
        });
    });
}
