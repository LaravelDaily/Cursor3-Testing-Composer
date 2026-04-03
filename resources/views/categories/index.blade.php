<x-layouts::app :title="__('Categories')">
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <flux:heading size="xl">{{ __('Categories') }}</flux:heading>
            <flux:button variant="primary" :href="route('categories.create')" icon="plus" wire:navigate>
                {{ __('New category') }}
            </flux:button>
        </div>

        <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
            <table class="min-w-full divide-y divide-zinc-200 text-start text-sm dark:divide-zinc-700">
                <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                    <tr>
                        <th class="px-4 py-3 font-medium text-zinc-700 dark:text-zinc-300">{{ __('Name') }}</th>
                        <th class="px-4 py-3 font-medium text-zinc-700 dark:text-zinc-300">{{ __('Slug') }}</th>
                        <th class="px-4 py-3 text-end font-medium text-zinc-700 dark:text-zinc-300">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 bg-white dark:divide-zinc-700 dark:bg-zinc-800">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="px-4 py-3 text-zinc-900 dark:text-zinc-100">{{ $category->name }}</td>
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{ $category->slug }}</td>
                            <td class="px-4 py-3 text-end">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <flux:button size="sm" variant="ghost" :href="route('categories.edit', $category)" wire:navigate>
                                        {{ __('Edit') }}
                                    </flux:button>
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline" onsubmit="return confirm('{{ __('Delete this category?') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <flux:button size="sm" variant="danger" type="submit">
                                            {{ __('Delete') }}
                                        </flux:button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-zinc-500 dark:text-zinc-400">
                                {{ __('No categories yet.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $categories->withQueryString()->links() }}
        </div>
    </div>
</x-layouts::app>
