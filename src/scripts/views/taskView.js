export const taskView = {
    section: document.querySelector('section'),

    // Renderiza la lista de tareas en el index
    renderTasks(tasks, onOptionClick) {
        this.section.innerHTML = '';
        tasks.forEach(task => {
            const card = document.createElement('div');
            card.className = 'card';
            card.innerHTML = `
                <div class="card__content">
                    <h2 class="card__title">${task.title}</h2>
                    <p class="card__description">${this.truncate(task.description)}</p>
                </div>
                <button class="btn btn--options options-btn" data-id="${task.id}">⋮</button>
            `;
            card.querySelector('.options-btn').onclick = () => onOptionClick(task.id);
            this.section.appendChild(card);
        });
    },

    truncate(desc) {
        if (!desc) return "";
        const words = desc.split(' ');
        return words.slice(0, 5).join(' ') + (words.length > 5 ? '...' : '');
    },

    // Métodos para actualizar los campos de los modales
    fillViewModal(task) {
        document.getElementById('view-title').innerText = task.title;
        document.getElementById('view-desc').innerText = task.description;
    },

    fillEditModal(task) {
        document.getElementById('edit-title').value = task.title;
        document.getElementById('edit-desc').value = task.description;
    },

    toggleModal(modalId, state) {
        document.getElementById(modalId).style.display = state ? 'block' : 'none';
    }
};