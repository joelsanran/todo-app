<script setup>
import { computed, ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';

const props = defineProps({ tasks: Array, filter: String, pending: Number, total: Number });

const priorities = ['baja', 'media', 'alta'];
const filters = ['todas', 'pendientes', 'completadas'];
const capitalize = (text) => text.charAt(0).toUpperCase() + text.slice(1);

const progress = computed(() =>
    props.total ? Math.round(((props.total - props.pending) / props.total) * 100) : 0
);

const form = useForm({ title: '', priority: 'media' });
const editingId = ref(null);
const editForm = useForm({ title: '', priority: 'media' });

const createTask = () => {
    form.post('/tasks', { preserveScroll: true, onSuccess: () => form.reset() });
};

const toggleTask = (task) => {
    router.patch(`/tasks/${task.id}`, { completed: !task.completed }, { preserveScroll: true });
};

const startEdit = (task) => {
    editingId.value = task.id;
    editForm.clearErrors();
    editForm.title = task.title;
    editForm.priority = task.priority;
};

const saveTask = () => {
    editForm.patch(`/tasks/${editingId.value}`, {
        preserveScroll: true,
        onSuccess: () => (editingId.value = null),
    });
};

const deleteTask = (task) => {
    if (confirm(`¿Eliminar "${task.title}"?`)) {
        router.delete(`/tasks/${task.id}`, { preserveScroll: true });
    }
};
</script>

<template>
    <main>
        <header>
            <h1>✨ Mis tareas</h1>
            <p><strong>{{ pending }}</strong> pendientes de {{ total }}</p>
            <div class="bar"><div :style="{ width: progress + '%' }"></div></div>
            <small>{{ progress }}% completado</small>
        </header>

        <section>
            <p v-if="$page.props.success" class="success">{{ $page.props.success }}</p>
            <p v-if="$page.props.errors.title" class="error">{{ $page.props.errors.title }}</p>

            <form class="create" @submit.prevent="createTask">
                <input v-model="form.title" placeholder="¿Qué tienes que hacer?" maxlength="255" required>
                <button class="primary" :disabled="form.processing">+ Agregar</button>

                <div class="chips">
                    <span>Prioridad:</span>
                    <button v-for="p in priorities" :key="p" type="button"
                            :class="['chip', p, { selected: form.priority === p }]"
                            @click="form.priority = p">
                        {{ capitalize(p) }}
                    </button>
                </div>
            </form>

            <nav>
                <Link v-for="f in filters" :key="f" :href="`/tasks?filter=${f}`"
                      :class="{ active: filter === f }" preserve-scroll>
                    {{ capitalize(f) }}
                </Link>
            </nav>

            <TransitionGroup name="list" tag="ul">
                <li v-for="task in tasks" :key="task.id" :class="[task.priority, { done: task.completed }]">
                    <form v-if="editingId === task.id" class="edit" @submit.prevent="saveTask">
                        <input v-model="editForm.title" maxlength="255" required>
                        <select v-model="editForm.priority">
                            <option v-for="p in priorities" :key="p" :value="p">{{ capitalize(p) }}</option>
                        </select>
                        <button class="primary" :disabled="editForm.processing">Guardar</button>
                        <button type="button" @click="editingId = null">Cancelar</button>
                    </form>

                    <template v-else>
                        <button class="check" :aria-label="task.completed ? 'Desmarcar' : 'Completar'"
                                @click="toggleTask(task)">
                            {{ task.completed ? '✓' : '' }}
                        </button>
                        <span class="title">{{ task.title }}</span>
                        <span :class="['chip', 'selected', task.priority]">{{ capitalize(task.priority) }}</span>
                        <button class="icon" title="Editar" aria-label="Editar" @click="startEdit(task)">✏️</button>
                        <button class="icon" title="Eliminar" aria-label="Eliminar" @click="deleteTask(task)">🗑️</button>
                    </template>
                </li>
            </TransitionGroup>

            <div v-if="tasks.length === 0" class="empty">
                <span>🎉</span>
                <p>No hay tareas aquí.</p>
            </div>
        </section>
    </main>
</template>