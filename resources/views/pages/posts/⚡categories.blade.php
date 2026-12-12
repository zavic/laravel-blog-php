<?php

use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Categories')] class extends Component {
    //
};
?>

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <flux:heading size="xl" level="1" class="font-bold!">Categories</flux:heading>
        <flux:button x-on:click="$flux.modal('create-category').show()" variant="primary" icon="plus"
            class="max-md:hidden">
            Create Category
        </flux:button>
        <flux:button x-on:click="$flux.modal('create-category').show()" variant="primary" icon="plus" size="sm"
            square class="md:hidden" />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Name</flux:table.column>
            <flux:table.column>Slug</flux:table.column>
            <flux:table.column align="end"></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>

            <flux:table.row>
                <flux:table.cell>Laravel</flux:table.cell>
                <flux:table.cell>laravel</flux:table.cell>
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

    <flux:modal name="create-category" class="sm:w-120">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Create new category</flux:heading>
            </div>

            <flux:input label="Name" placeholder="Enter category name..." wire:model="name" />

            <div class="flex gap-2">
                <flux:spacer />

                <flux:button x-on:click="$flux.modal('create-category').close()">Cancel</flux:button>
                <flux:button type="submit" variant="primary">Create</flux:button>
            </div>
        </div>
    </flux:modal>

</div>
