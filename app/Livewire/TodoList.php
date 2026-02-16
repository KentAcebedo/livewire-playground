<?php

namespace App\Livewire;

use Livewire\Component;

class TodoList extends Component
{
    public string $newTodo = '';
    public array $todos = [];

    public function addTodo(): void 
    {
        $this->validate([
            'newTodo' => 'required|min:2',
        ]);

        $this->todos[] = [
            'id' => uniqid(),
            'text' => $this->newTodo,
            'done' => false,
        ];

        $this->newTodo = '';
    }

    public function toggle(int $index): void
    {
        $this->todos[$index]['done'] = !$this->todos[$index]['done'];
    }

    public function remove(int $index): void
    {
        array_splice($this->todos, $index, 1);
    }
    public function render()
    {
        return view('livewire.todo-list');
    }
}
