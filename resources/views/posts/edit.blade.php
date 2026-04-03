<x-layouts::app :title="__('Edit post')">
    <div class="mx-auto flex max-w-2xl flex-col gap-6">
        <div>
            <flux:heading size="xl">{{ __('Edit post') }}</flux:heading>
            <flux:text class="mt-2">{{ __('Update title, category, or body.') }}</flux:text>
        </div>

        <form method="POST" action="{{ route('posts.update', $post) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('posts._form', ['post' => $post, 'categories' => $categories])

            <div class="flex flex-wrap gap-3">
                <flux:button variant="primary" type="submit">{{ __('Save') }}</flux:button>
                <flux:button variant="ghost" :href="route('posts.index')" wire:navigate>{{ __('Cancel') }}</flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>
