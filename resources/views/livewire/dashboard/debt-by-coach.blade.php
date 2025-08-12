{{-- <div class="p-6 bg-white rounded-lg shadow">
    <h2 class="text-2xl font-semibold mb-4">Resumen de Deudas por Coach</h2>
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2">Coach</th>
                <th class="px-4 py-2 text-right">Pagado</th>
                <th class="px-4 py-2 text-right">Pagado (total)</th>
                <th class="px-4 py-2 text-right">Pago Pendiente</th>
                <th class="px-4 py-2 text-right">Pendiente (total)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stats as $row)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $row->coach }}</td>
                <td class="px-4 py-2 text-right">{{ $row->paid_count }}</td>
                <td class="px-4 py-2 text-right">${{ number_format($row->paid_sum, 0, ',', '.') }}</td>
                <td class="px-4 py-2 text-right">{{ $row->unpaid_count }}</td>
                <td class="px-4 py-2 text-right">${{ number_format($row->unpaid_sum, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-2 text-center text-gray-500">No hay registros disponibles.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div> --}} 
<div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
       <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">Pago Pendiente</p>
    @forelse($stats as $row)

    {{-- <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Noteworthy technology
        acquisitions 2021</h5>
    </a>
    <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">Here are the biggest enterprise technology acquisitions
        of 2021 so far, in reverse chronological order.</p>
    <a href="#"
        class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
        Read more
        <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 14 10">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M1 5h12m0 0L9 1m4 4L9 9" />
        </svg>
    </a> --}}
    <ul class="max-w-md divide-y divide-gray-200 dark:divide-gray-700">
   <li class="pb-3 sm:py-4">
      <div class="flex items-center space-x-4 rtl:space-x-reverse">

         <div class="flex-1 min-w-0">
            <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
               {{ $row->coach }}
            </p>
            <p class="text-sm text-gray-500 truncate dark:text-gray-400">
               Cantidad Pendiente: {{ $row->unpaid_count }}
            </p>
         </div>
         <div class="inline-flex items-center text-base font-semibold text-gray-900 dark:text-white">
           $ {{ number_format($row->unpaid_sum, 0, ',', '.') }}
         </div>
      </div>
   </li>

    @empty
    <tr>
        <td colspan="5" class="px-4 py-2 text-center text-gray-500">No hay registros disponibles.</td>
    </tr>
    @endforelse
</div>