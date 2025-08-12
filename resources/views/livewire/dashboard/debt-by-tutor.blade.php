<div class="p-4 bg-white rounded shadow overflow-auto">
    <h2 class="text-xl font-semibold mb-4">Deudas por Apoderado y Coach</h2>

    <table class="w-full table-auto text-left border-collapse">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2">Apoderado</th>
                @foreach($coaches as $coach)
                    <th class="px-4 py-2 text-right">{{ $coach->name }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($stats as $tutorId => $data)
                <tr class="border-t">
                    <td class="px-4 py-2">
                        <a href="{{ route('tutors.show', $tutorId) }}" class="text-blue-600 hover:underline">
                            {{ $data['name'] }}
                        </a>
                    </td>
                    @foreach($coaches as $coach)
                        <td class="px-4 py-2 text-right">
                            ${{ number_format($data['debts'][$coach->id] ?? 0, 0, ',', '.') }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($coaches) + 1 }}" class="px-4 py-2 text-center text-gray-500">
                        No hay deudas pendientes por apoderado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>