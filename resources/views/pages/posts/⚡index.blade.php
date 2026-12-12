<?php

use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('All Posts')] class extends Component {
    // use \Livewire\WithPagination;
// public $sortBy = 'date';
// public $sortDirection = 'desc';
// public function sort($column) {
//     if ($this->sortBy === $column) {
//         $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
//     } else {
//         $this->sortBy = $column;
//         $this->sortDirection = 'asc';
//     }
// }
// #[\Livewire\Attributes\Computed]
// public function posts()
// {
//     return \App\Models\Post::query()
//         ->tap(fn ($query) => $this->sortBy ? $query->orderBy($this->sortBy, $this->sortDirection) : $query)
//         ->paginate(5);
// }
};
?>

<div class="space-y-4">
    <div class="flex justify-between items-center">
        <flux:heading size="xl" level="1" class="font-bold!">All Posts</flux:heading>
        <flux:button x-on:click="$flux.modal('create-post').show()" variant="primary" icon="plus">
            Create Post
        </flux:button>
    </div>

    <flux:input class="max-w-lg" icon="magnifying-glass" placeholder="Search posts..."></flux:input>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Title</flux:table.column>
            <flux:table.column class="max-lg:hidden">Author</flux:table.column>
            <flux:table.column class="max-md:hidden">Category</flux:table.column>
            <flux:table.column class="max-sm:hidden">Published at</flux:table.column>
            <flux:table.column align="end"></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            <flux:table.row>
                <flux:table.cell variant="strong" class="whitespace-normal wrap-break-words">
                    <a href="{{ route('posts.edit') }}" wire:navigate
                        class="line-clamp-2 font-medium text-zinc-800 hover:text-zinc-950 hover:underline dark:text-zinc-200 dark:hover:text-white">
                        Title post 1, Category: Laravel, Author: Caleb Porzio, Published: Jul 29, 10:45 AM
                    </a>
                </flux:table.cell>
                <flux:table.cell variant="strong" class="max-lg:hidden">
                    <div class="flex items-center gap-2">
                        <flux:avatar name="Caleb Porzio" size="sm" />
                        Caleb Porzio
                    </div>
                </flux:table.cell>
                <flux:table.cell class="max-md:hidden">Laravel</flux:table.cell>
                <flux:table.cell class="max-sm:hidden">
                    <div class="flex flex-col items-start justify-center">
                        <flux:badge color="green" size="sm">Published</flux:badge>
                        <span>Jul 29, 10:45 AM</span>
                    </div>
                </flux:table.cell>
                <flux:table.cell align="end">
                    <flux:dropdown>
                        <flux:button size="sm" variant="ghost" icon="ellipsis-horizontal" />

                        <flux:menu>
                            <flux:menu.item icon="pencil">Edit</flux:menu.item>
                            <flux:menu.item variant="danger" icon="trash">Delete</flux:menu.item>
                        </flux:menu>
                    </flux:dropdown>
                </flux:table.cell>
            </flux:table.row>
        </flux:table.rows>
    </flux:table>

    {{-- <flux:pagination :paginator="$posts" /> --}}

    <flux:modal name="create-post" class="sm:w-120">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Create new post</flux:heading>
            </div>

            <flux:input label="Title" placeholder="Write your post title" wire:model="title" />

            <div class="flex gap-2">
                <flux:spacer />

                <flux:button x-on:click="$flux.modal('create-post').close()">Cancel</flux:button>
                <flux:button type="submit" variant="primary">Create</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
