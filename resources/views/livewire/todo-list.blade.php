<div class="p-6 border rounded-lg shadow-sm max-w-md">
    <h2 class="text-xl font-semibold mb-4">My Todo List</h2>
    <form wire:submit="addTodo" class="flex gap-2 mb-4">
        <input type="text"
               wire:model="newTodo"
               placeholder="what needs to be done?"
               class="flex-1 px-3 py-2 border rounded"
            />
            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                Add
            </button>
    </form>

    @error('newTodo')
        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
    @enderror
    <ul class="space-y-2">
        @foreach ($todos as $index => $todo )
            <li class="flex items-center justify-between p-2 rounded {{ $todo['done'] ? 'bg-green-50 line-through text-gray-500' : 'bg-gray-50' }}">
                <span wire:click="toggle({{ $index }})" class="cursor-pointer flex-1">
                    {{ $todo['text'] }}
                </span>
                <button type="button" wire:click="remove({{ $index }})" class="text-red-500 hover:text-red-700 text-xl">
                    ×
                </button>
            </li>
        @endforeach
    </ul>
    
</div>
