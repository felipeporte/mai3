<div class="p-4 bg-white rounded-lg shadow mb-6">
    <h3 class="text-xl font-semibold mb-4">Generar Cuotas de Club (Masivas)</h3>

    <div class="grid grid-cols-3 gap-4 mb-4">
        {{-- Periodo (mes) --}}
        <input
            type="month"
            wire:model="period"
            class="form-input"
            min="2020-01"
            max="{{ now()->format('Y-m') }}"
        />

        {{-- Monto --}}
        <flux:input
            wire:model="amount"
            type="number"
            label="Monto Mensual"
        />

        {{-- Botón --}}
        <flux:button wire:click="generate" primary>
            Generar Cuotas Club
        </flux:button>
    </div>

    @error('period') <p class="text-red-500">{{ $message }}</p>@enderror
    @error('amount') <p class="text-red-500">{{ $message }}</p>@enderror

    @if(session()->has('success'))
        <p class="text-green-600">{{ session('success') }}</p>
    @endif
</div>
