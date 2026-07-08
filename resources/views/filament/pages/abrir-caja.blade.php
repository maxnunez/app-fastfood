<x-filament-panels::page>
    <x-filament-panels::form wire:submit.prevent="submit">
        {{ $this->form }}

        <div class="mt-6">
            @foreach ($this->getFormActions() as $action)
                {{ $action }}
            @endforeach
        </div>
    </x-filament-panels::form>
</x-filament-panels::page>