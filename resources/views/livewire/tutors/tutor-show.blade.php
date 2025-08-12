<div>
    <h1 class="mb-4 text-3xl font-extrabold text-gray-900 dark:text-white md:text-5xl lg:text-6xl"><span
            class="text-transparent bg-clip-text bg-gradient-to-r to-pink-500 from-purple-500">Datos de </span>
        tutor</h1>
    <p class="text-lg font-normal text-gray-500 lg:text-xl dark:text-gray-400">Aquí en Flowbite nos enfocamos en
        mercados
        donde la tecnología, la innovación y el capital pueden desbloquear valor a largo plazo y impulsar el crecimiento
        económico.</p>
    <div class="flex items-center mt-4 py-2">

        <a href="{{ route('tutors.index') }}">
            {{-- class="relative inline-flex items-center justify-left p-0.5 mb-2 me-2 overflow-hidden text-sm
            font-medium text-gray-900 rounded-lg group bg-gradient-to-br from-purple-500 to-pink-500
            group-hover:from-purple-500 group-hover:to-pink-500 hover:text-white dark:text-white focus:ring-4
            focus:outline-none focus:ring-purple-200 dark:focus:ring-purple-800">
            <span
                class="relative px-5 py-2.5 transition-all ease-in duration-75 bg-white dark:bg-gray-900 rounded-md group-hover:bg-transparent group-hover:dark:bg-transparent">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5}
                    stroke="currentColor" className="size-1">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                </svg>

                Volver
            </span> --}}
            <flux:button variant="primary" type="submit" class="w-full">Volver</flux:button>
        </a>
    </div>
    <div>

        <form wire:submit='submit' class="space-y-4">
            <div class="grid gap-6 mb-6 md:grid-cols-2">
                <a href="#"
                    class="block max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">

                    <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $tutor->name}}
                    </h5>
                    <ul>
                        @if ($tutor->athletes->isEmpty())
                        <li class="text-gray-500 dark:text-gray-400">No hay atletas asignados.</li>
                        @else
                        @foreach ($tutor->athletes as $athlete)
                        <li class="text-gray-500 dark:text-gray-400">{{ $athlete->name }}</li>
                        @endforeach
                        @endif
                    </ul>
                </a>
            </div>



        </form>
       @livewire('tutors.debts', ['tutor' => $tutor])
    </div>