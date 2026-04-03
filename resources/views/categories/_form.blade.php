<flux:field>
    <flux:label>{{ __('Name') }}</flux:label>
    <flux:input name="name" type="text" value="{{ old('name', $category?->name) }}" required autofocus />
    <flux:error name="name" />
</flux:field>

<flux:field>
    <flux:label>{{ __('Slug') }} <flux:text class="inline font-normal text-zinc-500">({{ __('optional') }})</flux:text></flux:label>
    <flux:input name="slug" type="text" value="{{ old('slug', $category?->slug) }}" />
    <flux:error name="slug" />
    <flux:text class="mt-1 text-sm text-zinc-500">{{ __('Leave empty to generate from the name.') }}</flux:text>
</flux:field>
