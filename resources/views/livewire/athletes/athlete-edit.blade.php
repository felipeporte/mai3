<div>
    <h1 class="mb-4 text-3xl font-extrabold text-gray-900 dark:text-white md:text-5xl lg:text-6xl"><span
            class="text-transparent bg-clip-text bg-gradient-to-r to-pink-500 from-purple-500">Editar</span>
        deportista</h1>
    <p class="text-lg font-normal text-gray-500 lg:text-xl dark:text-gray-400">Aquí en Flowbite nos enfocamos en
        mercados
        donde la tecnología, la innovación y el capital pueden desbloquear valor a largo plazo y impulsar el crecimiento
        económico.</p>
    <div class="flex items-center mt-4">
        <a href="{{ route('athletes.index') }}"
            class="relative inline-flex items-center justify-left p-0.5 mb-2 me-2 overflow-hidden text-sm font-medium text-gray-900 rounded-lg group bg-gradient-to-br from-purple-500 to-pink-500 group-hover:from-purple-500 group-hover:to-pink-500 hover:text-white dark:text-white focus:ring-4 focus:outline-none focus:ring-purple-200 dark:focus:ring-purple-800">
            <span
                class="relative px-5 py-2.5 transition-all ease-in duration-75 bg-white dark:bg-gray-900 rounded-md group-hover:bg-transparent group-hover:dark:bg-transparent">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5}
                    stroke="currentColor" className="size-1">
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

                    <flux:input wire:model="birth_date" type="date" max="{{ now()->toDateString() }}"
                        label="Fecha de Nacimiento" />

                </div>
            </div>
            <div class="mb-6">
                <flux:select wire:model="tutor_id" label="Apoderado">
                    <option value="">-- Sin apoderado --</option>
                    @foreach($tutors as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </flux:select>
            </div>
            <div class="mb-6">
                <flux:select wire:model="selected" multiple label="Disciplinas" class="h-40">
                    @foreach($disciplines as $d)
                    <flux:select.option value="{{ $d->id }}">
                        {{ $d->name }} (Coach: {{ $d->coach->name }})
                    </flux:select.option>
                    @endforeach
                </flux:select>
                @error('selected') <p class="text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <flux:button type="submit">Guardar</flux:button>
        </form>

    </div>