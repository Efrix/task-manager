import { taskView } from '../views/taskView.js';

export const taskController = {
    currentTaskId: null,

    async init() {
        await this.loadTasks();
        this.setupEventListeners();
    },

    async loadTasks() {
        try {
            const response = await fetch('src/api/task.php');
            const tasks = await response.json();
            taskView.renderTasks(tasks, (id) => this.openOptionsMenu(id));
        } catch (error) {
            console.error("Error al cargar tareas:", error);
        }
    },

    openOptionsMenu(id) {
        this.currentTaskId = id;
        taskView.toggleModal('modal', true);
    },

    // --- ACCIONES DE LECTURA ---
    async viewTaskDetails() {
        const response = await fetch(`src/api/task.php?id=${this.currentTaskId}`);
        const task = await response.json();
        taskView.fillViewModal(task);
        taskView.toggleModal('modal', false);
        taskView.toggleModal('view-modal', true);
    },

    // --- ACCIONES DE CREACIÓN ---
    async addTask() {
        const title = document.getElementById('task-title').value.trim();
        const desc = document.getElementById('task-desc').value.trim();

        if (title && desc) {
            await fetch('src/api/task.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ title, description: desc })
            });
            
            taskView.toggleModal('add-modal', false);
            this.resetAddForm();
            await this.loadTasks();
        } else {
            alert('Por favor, completa todos los campos.');
        }
    },

    // --- ACCIONES DE EDICIÓN ---
    async openEditModal() {
        const response = await fetch(`src/api/task.php?id=${this.currentTaskId}`);
        const task = await response.json();
        
        taskView.fillEditModal(task);
        taskView.toggleModal('modal', false);
        taskView.toggleModal('edit-modal', true);
    },

    async updateTask() {
        const title = document.getElementById('edit-title').value.trim();
        const desc = document.getElementById('edit-desc').value.trim();

        await fetch('src/api/task.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                id: this.currentTaskId, 
                title, 
                description: desc 
            })
        });

        taskView.toggleModal('edit-modal', false);
        await this.loadTasks();
    },

    // --- ACCIONES DE ELIMINACIÓN ---
    async deleteTask() {
        if (confirm('¿Estás seguro de que deseas eliminar esta tarea?')) {
            await fetch(`src/api/task.php?id=${this.currentTaskId}`, { method: 'DELETE' });
            taskView.toggleModal('modal', false);
            await this.loadTasks();
        }
    },

    resetAddForm() {
        document.getElementById('task-title').value = '';
        document.getElementById('task-desc').value = '';
    },

    setupEventListeners() {
        // --- Botones del Modal de Opciones ---
        document.getElementById('all-task').onclick = () => this.viewTaskDetails();
        document.getElementById('edit-btn').onclick = () => this.openEditModal();
        document.getElementById('delete-btn').onclick = () => this.deleteTask();

        // --- Botones de Agregar (Main) ---
        document.getElementById('add-task-btn').onclick = () => taskView.toggleModal('add-modal', true);
        document.getElementById('accept-add').onclick = () => this.addTask();
        document.getElementById('cancel-add').onclick = () => {
            taskView.toggleModal('add-modal', false);
            this.resetAddForm();
        };

        // --- Botones de Editar ---
        document.getElementById('accept-edit').onclick = () => this.updateTask();
        document.getElementById('cancel-edit').onclick = () => taskView.toggleModal('edit-modal', false);

        // --- Botones de Ver ---
        document.getElementById('close-view').onclick = () => taskView.toggleModal('view-modal', false);

        // --- Cerrar al hacer clic fuera (Escucha global) ---
        window.onclick = (event) => {
            if (event.target.classList.contains('modal')) {
                taskView.toggleModal(event.target.id, false);
            }
        };
    }
};