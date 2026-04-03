@php
    $postModel = $post;
@endphp

<flux:field>
    <flux:label>{{ __('Category') }}</flux:label>
    <select
        name="category_id"
        class="block w-full rounded-lg border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-800 shadow-xs focus:border-zinc-400 focus:outline-none focus:ring-2 focus:ring-zinc-400/20 dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-100"
        required
    >
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((int) old('category_id', $postModel?->category_id) === $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    <flux:error name="category_id" />
</flux:field>

<flux:field>
    <flux:label>{{ __('Title') }}</flux:label>
    <flux:input name="title" type="text" value="{{ old('title', $postModel?->title) }}" required />
    <flux:error name="title" />
</flux:field>

<flux:field>
    <flux:label>{{ __('Body') }}</flux:label>
    <flux:textarea name="post_text" rows="10" required>{{ old('post_text', $postModel?->post_text) }}</flux:textarea>
    <flux:error name="post_text" />
</flux:field>
