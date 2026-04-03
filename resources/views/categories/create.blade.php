<x-layouts::app :title="__('New category')">
    <div class="mx-auto flex max-w-xl flex-col gap-6">
        <div>
            <flux:heading size="xl">{{ __('New category') }}</flux:heading>
            <flux:text class="mt-2">{{ __('Add a category for your posts.') }}</flux:text>
        </div>

        <form method="POST" action="{{ route('categories.store') }}" class="space-y-6">
            @csrf
            @include('categories._form', ['category' => null])

            <div class="flex flex-wrap gap-3">
                <flux:button variant="primary" type="submit">{{ __('Create') }}</flux:button>
                <flux:button variant="ghost" :href="route('categories.index')" wire:navigate>{{ __('Cancel') }}</flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>
