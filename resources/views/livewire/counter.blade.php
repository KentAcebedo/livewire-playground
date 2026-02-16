<div class="p-6 border rounded-lg shadow-sm max-w-sm">
    <h2 class="flex items-center gap-4">Counter</h2>
    <button wire:click="decrement" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">-</button>
    <span class="text-2xl font-bold">{{ $count }}</span>
    <button wire:click="increment" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">+</button> 
    <button wire:click="resetFunction" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">reset</button>
</div>
