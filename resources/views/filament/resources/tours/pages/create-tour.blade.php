<x-filament-panels::page>
    <div x-data="{data: $wire.data}">
        {{-- <template x-if='data.cover_image !== null'>
            <img :src='data.cover_image.image.url' alt="">
        </template> --}}
    </div>
    {{ $this->form }}
    <x-filament::actions
        :actions="$this->getFormActions()"
    />
</x-filament-panels::page>
