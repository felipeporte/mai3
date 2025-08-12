<div> {{-- Único root element para Livewire --}}
    {{-- Selección Nativa --}}
    <div class="mb-4">
        <label class="form-label">Disciplina</label>
        <select wire:model.live="discipline_id" class="form-select">
            <option value="">-- Elige disciplina --</option>
            @foreach($disciplines as $d)
            <option value="{{ $d->id }}">
                {{ $d->name }} — ${{ number_format($d->price,0,',','.') }}
            </option>
            @endforeach
        </select>
        @error('discipline_id')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Input de Precio (flux o nativo) --}}
    <flux:input wire:model.live="price" label="Precio" type="number" readonly />
    @error('price')
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
    {{-- Input de Periodo --}}
    <flux:input wire:model.live="period" label="Periodo" type="month"
        placeholder="MM-YYYY" />
    @error('period')
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror   

    {{-- Botón --}}
    <flux:button wire:click="add" primary class="mt-4">
        Agregar
    </flux:button>

  @error('discipline_id') <p class="text-red-500">{{ $message }}</p>@enderror
  @error('period')        <p class="text-red-500">{{ $message }}</p>@enderror
  @error('price')         <p class="text-red-500">{{ $message }}</p>@enderror


</div>