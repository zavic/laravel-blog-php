@props([
    'categories' => [],
])

<flux:modal name="post-settings" class="p-5!" flyout>
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Post Settings</flux:heading>
            <flux:text class="mt-2">Make changes to your post settings.</flux:text>
        </div>

        <flux:input type="file" label="Cover Image" />

        <flux:input label="Slug" placeholder="your-post-slug" />

        <flux:textarea label="Excerpt" placeholder="Post excerpt..." />

        <flux:select label="Category">
            <flux:select.option value="">Uncategorized</flux:select.option>
            @forelse ($categories as $category)
                <flux:select.option :value="$category->id">{{ $category->name }}</flux:select.option>
            @empty
                <flux:select.option value="1">Category 1</flux:select.option>
                <flux:select.option value="2">Category 2</flux:select.option>
                <flux:select.option value="3">Category 3</flux:select.option>
            @endforelse
        </flux:select>
    </div>
</flux:modal>
