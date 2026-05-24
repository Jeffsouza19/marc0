<?php

declare(strict_types = 1);

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('projects.kanban-board')
        ->assertStatus(200);
});
