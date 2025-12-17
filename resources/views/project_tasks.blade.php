@extends('layouts.app')

@section('title', 'Tareas del Proyecto: ' . $project['name'])

@section('content')
<div class="container mx-auto p-4">
    {{-- Mostrar Mensajes de Sesión --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">Error: {{ $errors->first('error') ?? 'Por favor, revise los campos.' }}</span>
        </div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Proyecto: {{ $project['name'] }}
        </h1>
        <button onclick="document.getElementById('addTaskModal').classList.remove('hidden')" 
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow-lg transition duration-300">
            + Añadir Tarea
        </button>
    </div>

    <p class="text-gray-600 mb-8">{{ $project['description'] }}</p>

    <!-- Tabla de Tareas -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-100 text-left text-gray-600 uppercase text-sm">
                    <th class="px-5 py-3 border-b-2 border-gray-200">Título</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200">Vencimiento</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200">Completada</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($project['tasks'] as $task)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        <p class="text-gray-900 whitespace-no-wrap">{{ $task['title'] }}</p>
                    </td>
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        <p class="text-gray-900 whitespace-no-wrap">{{ $task['due_date'] ?? 'N/A' }}</p>
                    </td>
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        {{-- Formulario para Toggle Complete --}}
                        <form action="{{ route('tasks.toggle', $task['id']) }}" method="POST" class="inline-block">
                            @csrf
                            <button type="submit" class="relative inline-block px-3 py-1 font-semibold leading-tight rounded-full 
                                {{ $task['is_completed'] ? 'bg-green-200 text-green-900' : 'bg-red-200 text-red-900' }} 
                                hover:opacity-75 transition duration-150">
                                {{ $task['is_completed'] ? 'Completada' : 'Pendiente' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        {{-- Botón para abrir modal de edición --}}
                        <button onclick="openEditModal({{ json_encode($task) }})" 
                                class="text-blue-600 hover:text-blue-900 mr-3">Editar</button>
                        
                        {{-- Formulario para Eliminar --}}
                        <form action="{{ route('tasks.destroy', $task['id']) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Está seguro de eliminar esta tarea?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-gray-500">No hay tareas en este proyecto.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL PARA AÑADIR TAREA --}}
@include('partials.task_modal', ['action' => route('tasks.store'), 'method' => 'POST', 'modalId' => 'addTaskModal', 'task' => null, 'projectId' => $project['id']])

{{-- MODAL PARA EDITAR TAREA (Se cargará con JS) --}}
@include('partials.task_modal', ['action' => route('tasks.update', 0), 'method' => 'PATCH', 'modalId' => 'editTaskModal', 'task' => null, 'projectId' => $project['id']])

@endsection

@push('scripts')
<script>
    // Función para abrir el modal de edición y poblar los datos
    function openEditModal(task) {
        const modal = document.getElementById('editTaskModal');
        const form = document.getElementById('editTaskForm');
        
        // 1. Actualizar la acción del formulario para apuntar a la tarea correcta
        // Asumo que su ruta tasks.update espera el ID como parámetro
        const updateUrl = '{{ route('tasks.update', ['task' => 'TASK_ID_PLACEHOLDER']) }}'.replace('TASK_ID_PLACEHOLDER', task.id);
        form.action = updateUrl;

        // 2. Poblar los campos
        form.querySelector('#edit_title').value = task.title;
        form.querySelector('#edit_due_date').value = task.due_date || '';
        form.querySelector('#edit_is_completed').checked = task.is_completed;
        form.querySelector('#edit_projects_id').value = task.projects_id; // Asegurar que el ID del proyecto se mantenga

        // 3. Mostrar el modal
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Función para cerrar modales
    function closeModals() {
        document.getElementById('addTaskModal').classList.add('hidden');
        document.getElementById('editTaskModal').classList.add('hidden');
        document.getElementById('addTaskModal').classList.remove('flex');
        document.getElementById('editTaskModal').classList.remove('flex');
    }
</script>
@endpush
