<div class="p-6 bg-white rounded shadow max-w-xl mx-auto">
    <h2 class="text-xl font-semibold mb-4">Consulta de Deuda de Apoderado</h2>

    <div class="mb-4">
        <input
            type="text"
            wire:model.live="dni"
            placeholder="xx.xxx.xxx-x"
            class="form-input w-full"
        />
        @error('dni') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <flux:button wire:click="loadDebts" primary>
        Consultar
    </flux:button>

    @if($tutor)
        <h3 class="mt-6 text-lg font-bold">{{ $tutor->name }} (DNI: {{ $tutor->dni }})</h3>

        {{-- Deuda con coaches --}}
        @if(empty($stats))
            <p class="text-gray-500">No hay deudas pendientes con coaches.</p>
        @else
            <table class="w-full table-auto mt-4 border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 text-left">Coach</th>
                        <th class="px-4 py-2 text-right">Monto Pendiente</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stats as $row)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $row->coach }}</td>
                            <td class="px-4 py-2 text-right">
                                ${{ number_format($row->unpaid_sum, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        {{-- Deuda con el club --}}
        <div class="mt-6">
            <h4 class="font-semibold">Deuda Mensual del Club</h4>
            <p class="text-lg">
                ${{ number_format($clubDebt, 0, ',', '.') }}
            </p>
        </div>
    @endif
</div>
