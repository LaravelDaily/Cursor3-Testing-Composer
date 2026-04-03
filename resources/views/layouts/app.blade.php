<x-layouts::app.sidebar :title="$title ?? null">
    <flux:main>
        @if (session('success'))
            <flux:callout variant="success" class="mb-4">
                {{ session('success') }}
            </flux:callout>
        @endif

        {{ $slot }}
    </flux:main>
</x-layouts::app.sidebar>
