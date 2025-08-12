<div class="p-4 bg-white rounded shadow mb-6">
  <h3 class="text-xl font-semibold mb-4">Generar Deudas Masivas</h3>

  <div class="grid grid-cols-4 gap-4 mb-4">

    {{-- Periodo --}}
    <select wire:model.live="discipline_id" class="form-select">
      @foreach($disciplines as $d)
        <option value="{{ $d->id }}">
          {{ $d->name }} — ({{ $d->coach->name }})
        </option>
      @endforeach
    </select>

    {{-- Mes --}}
    <input
      type="month"
      wire:model="period"
      class="form-input"
      min="2020-01"
      max="{{ now()->format('Y-m') }}"
    />

    {{-- Precio --}}
    <flux:input
      wire:model.live="price"
      type="number"
      label="Precio"
      readonly
    />

    {{-- Botón --}}

    <flux:button wire:click="generate" primary>
      Generar
    </flux:button>
  </div>

  @error('discipline_id') <p class="text-red-500">{{ $message }}</p>@enderror
  @error('period')        <p class="text-red-500">{{ $message }}</p>@enderror
  @error('price')         <p class="text-red-500">{{ $message }}</p>@enderror

  @if(session()->has('success'))
    <p class="mt-2 text-green-600">{{ session('success') }}</p>
  @endif
</div>
