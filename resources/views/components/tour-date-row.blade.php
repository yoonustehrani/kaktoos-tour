<tr wire:key='date-{{ $date->id }}'>
    <td class="p-2 whitespace-nowrap">
        <div class="flex items-center justify-center gap-3">
            <div class="font-medium text-gray-800">{{ jalali($date->start_date)->toDateString() }}</div>
        </div>
    </td>
    <td class="p-2 whitespace-nowrap">
        <div class="flex items-center justify-center gap-3">
            <div class="font-medium text-gray-800">{{ jalali($date->end_date)->toDateString() }}</div>
        </div>
    </td>
    <td class="p-2 whitespace-nowrap">
        <div class="flex items-center justify-center gap-3">
            <div class="font-medium text-gray-800">{{ $date->status->getTitleFa() }}</div>
        </div>
    </td>
    <td>
        <div class="flex items-center justify-center gap-3">
            <div class="font-medium text-gray-800">{{ $date->capacity }}</div>
        </div>
    </td>
    {{-- <td class="p-2 whitespace-nowrap">
        <div class="text-center">{{ $destination->pivot->number_of_nights }} شب</div>
    </td>
    <td class="p-2 whitespace-nowrap">
        <div class="text-center font-medium text-green-500">
            @if ($destination->pivot->requires_visa)
                {{ $destination->pivot->visa_preparation_days }} روز
            @else
                <span class="text-red-500"><i class="fi fi-rs-cross h-5"></i></span>
            @endif
        </div>
    </td> --}}
    <td class="p-2 whitespace-nowrap">
        <div class="text-lg text-center flex items-center justify-center gap-2">
            <a class="p-1 size-fit rounded-md shadow-sm text-gray-200 bg-gray-900"
                href="{{ route('tour_dates.edit', ['date' => $date->id]) }}"
                wire:navigate>
                <i class="block size-5 fi fi-rs-pencil"></i>
            </a>
            <button wire:click="removeDate('{{ $date->id }}')" type="button" class="bg-red-200 text-red-500 flex items-center justify-center p-1 rounded-lg">
                <i class="fi fi-rs-trash h-5 text-xl"></i>
            </button>
        </div>
    </td>
</tr>