@props([
    'title' => 'Untitled post',
])

<flux:header class="max-sm:px-4! gap-2 border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800">
    <flux:dropdown>
        <flux:button square variant="primary" size="sm">
            <x-app-logo-icon class="size-5 text-white dark:text-black" />
        </flux:button>

        <flux:menu>
            <flux:menu.item icon="layout-grid" :href="route('dashboard')" wire:navigate>Dashboard</flux:menu.item>
            <flux:menu.item icon="document-text" :href="route('posts.index')" wire:navigate>All Posts</flux:menu.item>
        </flux:menu>
    </flux:dropdown>

    <flux:spacer />

    <flux:modal.trigger name="post-settings">
        <flux:button variant="filled" icon="document-text" class="max-w-xs sm:max-w-md">
            <span class="truncate font-bold">{{ $title ?: 'Untitled post' }}</span>
        </flux:button>
    </flux:modal.trigger>

    <flux:spacer />

    <flux:modal.trigger name="post-settings">
        <flux:button icon="panel-right" variant="ghost" inset />
    </flux:modal.trigger>
</flux:header>
