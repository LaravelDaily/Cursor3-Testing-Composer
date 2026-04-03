<x-layouts::app :title="__('New post')">
    <div class="mx-auto flex max-w-2xl flex-col gap-6">
        <div>
            <flux:heading size="xl">{{ __('New post') }}</flux:heading>
            <flux:text class="mt-2">{{ __('Write a new blog post.') }}</flux:text>
        </div>

        <form method="POST" action="{{ route('posts.store') }}" class="space-y-6">
            @csrf
            @include('posts._form', ['post' => null, 'categories' => $categories])

            <div class="flex flex-wrap gap-3">
                <flux:button variant="primary" type="submit">{{ __('Create') }}</flux:button>
                <flux:button variant="ghost" :href="route('posts.index')" wire:navigate>{{ __('Cancel') }}</flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>
