<x-filament-panels::page>
    <div x-data="{data: $wire.data}">
        {{-- <template x-if='data.cover_image !== null'>
            <img :src='data.cover_image.image.url' alt="">
        </template> --}}
    </div>
    <form wire:submit="create">
        {{ $this->form }}
        <div class="mt-4 py-3">
            <x-filament::actions
                :actions="$this->getFormActions()"
            />
        </div>
    </form>
</x-filament-panels::page>
