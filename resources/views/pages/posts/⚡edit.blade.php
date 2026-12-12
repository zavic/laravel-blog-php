<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::editor')] #[Title('Edit Post')] class extends Component {
    //
};
?>

<div class="flex h-dvh flex-col">
    <x-posts.editor-header title="Untitled post" />

    <flux:main class="flex flex-1 flex-col gap-6 max-sm:p-4!">
        <flux:input label="Title" placeholder="Write your post title" />

        <flux:textarea label="Content" placeholder="Write your content here" field:class="flex! flex-1 flex-col"
            class="flex-1" resize="none" />
    </flux:main>

    <x-posts.settings-flyout />
</div>
