<div class="w-full">
    <!-- Mensaje de éxito/error -->
    @if ($message)
        <div class="mb-4 p-4 rounded-lg @if ($messageType === 'success') bg-green-100 text-green-700 @else bg-red-100 text-red-700 @endif">
            <div class="flex justify-between items-center">
                <span>{{ $message }}</span>
                <button wire:click="clearMessage" class="text-sm font-bold">×</button>
            </div>
        </div>
    @endif

    <!-- Botón para mostrar/ocultar formulario -->
    <div class="mb-6">
        <button 
            wire:click="toggleForm" 
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
        >
            @if ($showForm)
                Cancelar
            @else
                Nuevo Usuario
            @endif
        </button>
    </div>

    <!-- Formulario de registro/edición -->
    @if ($showForm)
        <div class="bg-white rounded-lg shadow-md p-6 mb-8 border-l-4 border-blue-600">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">
                {{ $editingId ? 'Editar Usuario' : 'Registrar Nuevo Usuario' }}
            </h2>

            <form wire:submit="save" class="space-y-4">
                <!-- Nombre -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                    <input 
                        type="text" 
                        id="name"
                        wire:model.blur="name" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Ingrese el nombre"
                    >
                    @error('name')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Correo Electrónico</label>
                    <input 
                        type="email" 
                        id="email"
                        wire:model.blur="email" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="correo@ejemplo.com"
                    >
                    @error('email')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Contraseña -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Contraseña
                        @if ($editingId)
                            <span class="text-gray-500 text-xs">(dejar en blanco para no cambiar)</span>
                        @endif
                    </label>
                    <input 
                        type="password" 
                        id="password"
                        wire:model.blur="password" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Contraseña de al menos 8 caracteres"
                    >
                    @error('password')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Rol -->
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Rol</label>
                    <select 
                        id="role"
                        wire:model="role" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    >
                        <option value="user">Usuario</option>
                        <option value="moderator">Moderador</option>
                        <option value="admin">Administrador</option>
                    </select>
                    @error('role')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Botones -->
                <div class="flex gap-2 pt-4">
                    <button 
                        type="submit" 
                        class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium"
                    >
                        {{ $editingId ? 'Actualizar' : 'Registrar' }}
                    </button>
                    <button 
                        type="button"
                        wire:click="resetForm" 
                        class="flex-1 px-4 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition font-medium"
                    >
                        Limpiar
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Búsqueda y filtros -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-xl font-bold mb-4 text-gray-800">Búsqueda y Filtros</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Búsqueda por nombre/email -->
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Buscar por nombre o correo</label>
                <input 
                    type="text" 
                    id="search"
                    wire:model.live.debounce="search" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    placeholder="Ingrese nombre o correo..."
                >
            </div>

            <!-- Filtro por rol -->
            <div>
                <label for="filterRole" class="block text-sm font-medium text-gray-700 mb-2">Filtrar por rol</label>
                <select 
                    id="filterRole"
                    wire:model.live="filterRole" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                >
                    <option value="">Todos los roles</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role }}">{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Información -->
        <div class="mt-4 text-sm text-gray-600">
            <p>Mostrando <strong>{{ $users->count() }}</strong> de <strong>{{ $users->total() }}</strong> usuarios</p>
        </div>
    </div>

    <!-- Tabla de usuarios -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">ID</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nombre</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Correo</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Rol</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Registrado</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($users as $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $user->id }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full text-xs font-bold 
                                    @if ($user->role === 'admin') bg-red-100 text-red-800
                                    @elseif ($user->role === 'moderator') bg-yellow-100 text-yellow-800
                                    @else bg-blue-100 text-blue-800
                                    @endif
                                ">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $user->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button 
                                    wire:click="edit({{ $user->id }})" 
                                    class="px-3 py-1 bg-blue-500 text-white text-xs rounded hover:bg-blue-600 transition mr-2"
                                >
                                    Editar
                                </button>
                                <button 
                                    wire:click="delete({{ $user->id }})" 
                                    onclick="return confirm('¿Está seguro de que desea eliminar este usuario?')"
                                    class="px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600 transition"
                                >
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <p class="text-lg">No se encontraron usuarios</p>
                                <p class="text-sm">Intente ajustar los filtros o registre un nuevo usuario</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        @if ($users->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
