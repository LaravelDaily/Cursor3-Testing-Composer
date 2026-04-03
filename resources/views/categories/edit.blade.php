<x-layouts::app :title="__('Edit category')">
    <div class="mx-auto flex max-w-xl flex-col gap-6">
        <div>
            <flux:heading size="xl">{{ __('Edit category') }}</flux:heading>
            <flux:text class="mt-2">{{ __('Update name or URL slug.') }}</flux:text>
        </div>

        <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('categories._form', ['category' => $category])

            <div class="flex flex-wrap gap-3">
                <flux:button variant="primary" type="submit">{{ __('Save') }}</flux:button>
                <flux:button variant="ghost" :href="route('categories.index')" wire:navigate>{{ __('Cancel') }}</flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>
