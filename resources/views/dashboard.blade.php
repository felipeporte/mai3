<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            {{-- Gráfica 1 (puede seguir siendo placeholder) --}}
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
              <livewire:dashboard.debt-by-tutor />
            </div>

            {{-- Aquí mostramos el Livewire de deudas por coach --}}
            
                <livewire:dashboard.debt-by-coach />


            {{-- Gráfica 3 (placeholder) --}}
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">

               {{--  <livewire:tutors.debts :tutor=1 /> --}}
            </div>
        </div>

        {{-- Panel grande inferior, podrías usar otro Livewire o dejar placeholder --}}
        <div
            class=" relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">

             <livewire:dashboard.debt-by-tutor />
        </div>
    </div>
</x-layouts.app>