<div 
    wire:key="item-{{ $item['id'] }}"
    wire:click="selectItem('{{ $item['id'] }}', '{{ $item['name_fa'] ?: $item['name'] }}')"
    class="p-2 hover:bg-blue-100 cursor-pointer flex justify-between"
>
    @if ($item['image'])
        <span>
            <img width="20px" height="20px" src="{{ asset($item['image']['path']) }}" alt="">
        </span>
    @endif
    <span>{{ $item['name_fa'] ?: $item['name'] }}</span>
    <span class="text-gray-500">{{ $item['iata_code'] }}</span>
</div>