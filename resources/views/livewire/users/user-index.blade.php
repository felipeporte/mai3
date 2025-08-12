<div
    class="w-full p-4 bg-white border border-gray-200 rounded-lg shadow-sm sm:p-8 dark:bg-gray-800 dark:border-gray-700">

    <div class="relative mb-6 w-full py-2">
        <flux:heading size="xl" level="1">Ajustes</flux:heading>
        <flux:subheading size="lg" class="mb-6">Administrar los usuarios.</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <div>

        @session('success')
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400"
            role="alert">
            {{ $value }}
        </div>

        @endsession
        @can('users.create')
            <a href="{{ route('users.create') }}">
                <flux:button variant="primary" type="submit">Crear Usuario</flux:button>
            </a>
            
        @endcan

        <div class="relative overflow-x-auto shadow-md sm:rounded-lg py-3">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            Id
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Nombre
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Email
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Roles
                        </th>
                        <th scope="col" class="px-6 py-3 w-80">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                    <tr
                        class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ $user->id }}
                        </th>
                        <td class="px-6 py-4">
                            {{ $user->name }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $user->email }}
                        </td>
                        <td class="px-6 py-4">
                            @if ($user->roles)
                            @foreach ($user->roles as $role)
                            <flux:badge class="m-1">{{ $role->name }}</flux:badge>
                            @endforeach
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('users.show', $user->id) }}"
                                class="px-1 font-medium text-gray-600 dark:text-gray-500 hover:underline">Ver</a>

                            <a href="{{ route('users.edit', $user->id) }}"
                                class="px-1 font-medium text-gray-600 dark:text-gray-500 hover:underline">Editar</a>

                            <button wire:click='delete({{ $user->id }})'
                                wire:confirm="¿Estás seguro de que deseas eliminar este usuario?"
                                class="px-1 font-medium text-red-600 dark:text-red-500 hover:underline">Eliminar</button>
                        </td>
                    </tr>
                    @endforeach
                    @if ($users->isEmpty())
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                            No hay usuarios registrados.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

    </div>
</div>