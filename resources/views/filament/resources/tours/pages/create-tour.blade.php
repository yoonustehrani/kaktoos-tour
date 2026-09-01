<x-filament-panels::page>
    <div x-data>
        <p x-text="$wire.data.title || 'Nothing typed yet...'"></p>
    </div>
    {{ $this->form }}
</x-filament-panels::page>
