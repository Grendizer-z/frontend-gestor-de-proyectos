{{-- Este parcial requiere: $action, $method, $modalId, $projectId, $task (opcional) --}}
<div id="{{ $modalId }}" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <h2 class="text-2xl font-semibold mb-4">{{ $method === 'POST' ? 'Añadir Nueva Tarea' : 'Editar Tarea' }}</h2>
        
        <form id="{{ $modalId }}Form" action="{{ $action }}" method="POST">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif

            {{-- Campo oculto para el ID del proyecto --}}
            <input type="hidden" id="{{ $modalId }}_projects_id" name="projects_id" value="{{ $projectId }}">

            <div class="mb-4">
                <label for="{{ $modalId }}_title" class="block text-gray-700 text-sm font-bold mb-2">Título</label>
                <input type="text" id="{{ $modalId }}_title" name="title" required
                       value="{{ old('title', $task['title'] ?? '') }}"
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <div class="mb-4">
                <label for="{{ $modalId }}_due_date" class="block text-gray-700 text-sm font-bold mb-2">Fecha de Vencimiento</label>
                <input type="date" id="{{ $modalId }}_due_date" name="due_date"
                       value="{{ old('due_date', $task['due_date'] ?? '') }}"
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <div class="mb-6 flex items-center">
                <input type="checkbox" id="{{ $modalId }}_is_completed" name="is_completed" value="1"
                       {{ old('is_completed', $task['is_completed'] ?? false) ? 'checked' : '' }}
                       class="mr-2 leading-tight">
                <label for="{{ $modalId }}_is_completed" class="text-sm text-gray-700">Completada</label>
            </div>

            <div class="flex justify-end">
                <button type="button" onclick="closeModals()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2 transition duration-300">
                    Cancelar
                </button>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow-lg transition duration-300">
                    Guardar Tarea
                </button>
            </div>
        </form>
    </div>
</div>
