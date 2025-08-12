<div>
    <h1 class="mb-4 text-3xl font-extrabold text-gray-900 dark:text-white md:text-5xl lg:text-6xl"><span
            class="text-transparent bg-clip-text bg-gradient-to-r to-pink-500 from-purple-500">Editar un</span>
        usuario</h1>
    <p class="text-lg font-normal text-gray-500 lg:text-xl dark:text-gray-400">Aquí en Flowbite nos enfocamos en mercados
        donde la tecnología, la innovación y el capital pueden desbloquear valor a largo plazo y impulsar el crecimiento económico.</p>
    <div class="flex items-center mt-4">
        <a href="{{ route('users.index') }}"
            class="relative inline-flex items-center justify-left p-0.5 mb-2 me-2 overflow-hidden text-sm font-medium text-gray-900 rounded-lg group bg-gradient-to-br from-purple-500 to-pink-500 group-hover:from-purple-500 group-hover:to-pink-500 hover:text-white dark:text-white focus:ring-4 focus:outline-none focus:ring-purple-200 dark:focus:ring-purple-800">
            <span
                class="relative px-5 py-2.5 transition-all ease-in duration-75 bg-white dark:bg-gray-900 rounded-md group-hover:bg-transparent group-hover:dark:bg-transparent">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-1">
  <path strokeLinecap="round" strokeLinejoin="round" d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
</svg>

                Volver
            </span>
        </a>
    </div>
    <div>

        <form wire:submit='submit' class="space-y-4">
            <div class="grid gap-6 mb-6 md:grid-cols-2">
                <div>
                    <flux:input wire:model="name" type="text" label="Nombre" />
                </div>
                <div>
                    {{-- <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label> --}}
                    <flux:input wire:model="email" type="email" label="Email" />
{{--                     <input type="email" id="email" wire:model="email"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        placeholder="ejemplo@correo.com" required /> --}}
                </div>
            </div>
            <div class="mb-6">
                <flux:input wire:model="password" type="password" label="Contraseña" />

            </div>
            <div class="mb-6">
                <flux:input wire:model="password_confirmation" type="password" label="Confirmar contraseña" />
            </div>
                        <flux:checkbox.group wire:model="roles" label="Permisos">
                @foreach ($allRoles as $role)
                <flux:checkbox value="{{ $role->name }}" label="{{ $role->name }}" />
                @endforeach
            </flux:checkbox.group>
            <flux:button type="submit">Guardar</flux:button>
        </form>

    </div>