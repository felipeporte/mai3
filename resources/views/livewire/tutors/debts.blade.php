<div class="p-4 bg-white rounded shadow">
  {{-- Selector de mes --}}
  <div class="mb-4 flex items-center gap-2">
    <label class="font-medium">Periodo:</label>
    <input
      type="month"
      wire:model.live="viewPeriod"
      class="form-input"
      min="2020-01"
      max="{{ now()->format('Y-m') }}"
    />
  </div>

  <h3 class="text-xl font-semibold mb-4">
    Deudas de {{ $tutor->name }} — {{ \Carbon\Carbon::createFromFormat('Y-m', $viewPeriod)->translatedFormat('F Y') }}
  </h3>

  @if(empty($deudasPorCoach))
    <p>No hay deudas pendientes para {{ \Carbon\Carbon::createFromFormat('Y-m', $viewPeriod)->translatedFormat('F Y') }}.</p>
  @else
    <table class="w-full table-auto">
      <thead>
        <tr class="bg-gray-100">
          <th class="px-4 py-2 text-left">Coach</th>
          <th class="px-4 py-2 text-right">Monto {{ \Carbon\Carbon::createFromFormat('Y-m', $viewPeriod)->format('Y-m') }}</th>
        </tr>
      </thead>
      <tbody>
        @foreach($deudasPorCoach as $coach => $monto)
          <tr>
            <td class="px-4 py-2">{{ $coach }}</td>
            <td class="px-4 py-2 text-right">
              ${{ number_format($monto, 0, ',', '.') }}
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</div>
