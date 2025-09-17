<?php

use Livewire\Volt\Component;

new class extends Component
{
    public int $count = 0;
    public array $items = [];
    public bool $isVisible = true;
    public string $newItemText = '';
    public string $status = 'Alpine integration ready';

    public function increment(): void
    {
        $this->count++;
        $this->status = "Count incremented to {$this->count}";
    }

    public function decrement(): void
    {
        if ($this->count > 0) {
            $this->count--;
            $this->status = "Count decremented to {$this->count}";
        }
    }

    public function toggle(): void
    {
        $this->isVisible = !$this->isVisible;
        $this->status = $this->isVisible ? 'Content is now visible' : 'Content is now hidden';
    }

    public function addItem(): void
    {
        if (!empty($this->newItemText)) {
            $this->items[] = [
                'id' => count($this->items) + 1,
                'text' => $this->newItemText,
                'created_at' => now()->format('H:i:s')
            ];
            $this->newItemText = '';
            $this->status = 'Item added successfully';
        }
    }

    public function removeItem($index): void
    {
        if (isset($this->items[$index])) {
            unset($this->items[$index]);
            $this->items = array_values($this->items); // Re-index array
            $this->status = 'Item removed successfully';
        }
    }

    public function clearItems(): void
    {
        $this->items = [];
        $this->status = 'All items cleared';
    }

    public function reset(): void
    {
        $this->count = 0;
        $this->items = [];
        $this->isVisible = true;
        $this->newItemText = '';
        $this->status = 'Component reset to initial state';
    }
}; ?>

<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md" 
     x-data="{ 
        localCount: $wire.entangle('count'),
        showAdvanced: false,
        animationClass: ''
     }">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Alpine Integration Component</h2>
    
    <div class="mb-4 p-3 bg-purple-100 border border-purple-400 text-purple-700 rounded">
        <strong>Status:</strong> <span x-text="$wire.status"></span>
    </div>

    <!-- Counter Section with Alpine + $wire -->
    <div class="border rounded-lg p-4 mb-4">
        <h3 class="text-lg font-semibold mb-3">Counter (Alpine + Livewire)</h3>
        
        <div class="flex items-center space-x-4 mb-3">
            <button 
                @click="$wire.decrement(); animationClass = 'animate-pulse'"
                class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded transition duration-200"
            >
                -
            </button>
            
            <div class="text-2xl font-bold min-w-[60px] text-center" 
                 :class="animationClass"
                 @animationend="animationClass = ''">
                <span x-text="$wire.count"></span>
            </div>
            
            <button 
                @click="$wire.increment(); animationClass = 'animate-pulse'"
                class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded transition duration-200"
            >
                +
            </button>
        </div>

        <div class="text-sm text-gray-600">
            Local Alpine count: <span x-text="localCount"></span>
        </div>
    </div>

    <!-- Visibility Toggle Section -->
    <div class="border rounded-lg p-4 mb-4">
        <h3 class="text-lg font-semibold mb-3">Visibility Toggle</h3>
        
        <button 
            @click="$wire.toggle()"
            class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 mb-3"
        >
            <span x-text="$wire.isVisible ? 'Hide Content' : 'Show Content'"></span>
        </button>

        <div x-show="$wire.isVisible" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform scale-95"
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform scale-100"
             x-transition:leave-end="opacity-0 transform scale-95"
             class="bg-gray-50 p-4 rounded border">
            <p class="text-gray-700">This content can be toggled with Alpine transitions!</p>
            <p class="text-sm text-gray-500 mt-2">Current count from Livewire: <span x-text="$wire.count"></span></p>
        </div>
    </div>

    <!-- Dynamic Items Section -->
    <div class="border rounded-lg p-4 mb-4">
        <h3 class="text-lg font-semibold mb-3">Dynamic Items</h3>
        
        <div class="flex space-x-3 mb-3">
            <input 
                type="text" 
                wire:model="newItemText"
                @keydown.enter="$wire.addItem()"
                placeholder="Enter item text"
                class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
            <button 
                @click="$wire.addItem()"
                class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-md transition duration-200"
            >
                Add
            </button>
        </div>

        <div class="space-y-2">
            @forelse($items as $index => $item)
                <div class="flex items-center justify-between bg-gray-50 p-3 rounded border"
                     x-data="{ removing: false }"
                     x-show="!removing"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 transform scale-100"
                     x-transition:leave-end="opacity-0 transform scale-95">
                    <div>
                        <span class="font-medium">{{ $item['text'] }}</span>
                        <span class="text-sm text-gray-500 ml-2">({{ $item['created_at'] }})</span>
                    </div>
                    <button 
                        @click="removing = true; setTimeout(() => $wire.removeItem({{ $index }}), 200)"
                        class="bg-red-500 hover:bg-red-600 text-white text-sm py-1 px-2 rounded transition duration-200"
                    >
                        Remove
                    </button>
                </div>
            @empty
                <div class="text-gray-500 text-center py-4">No items added yet</div>
            @endforelse
        </div>

        @if(count($items) > 0)
            <button 
                @click="$wire.clearItems()"
                class="mt-3 bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-md transition duration-200"
            >
                Clear All Items
            </button>
        @endif
    </div>

    <!-- Advanced Alpine Features -->
    <div class="border rounded-lg p-4 mb-4">
        <h3 class="text-lg font-semibold mb-3">Advanced Alpine Features</h3>
        
        <button 
            @click="showAdvanced = !showAdvanced"
            class="bg-purple-500 hover:bg-purple-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 mb-3"
        >
            <span x-text="showAdvanced ? 'Hide Advanced' : 'Show Advanced'"></span>
        </button>

        <div x-show="showAdvanced" x-collapse>
            <div class="bg-gray-50 p-4 rounded space-y-3">
                <div>
                    <strong>Reactive Calculations:</strong>
                    <p>Double count: <span x-text="$wire.count * 2"></span></p>
                    <p>Items count: <span x-text="$wire.items.length"></span></p>
                    <p>Total interactions: <span x-text="$wire.count + $wire.items.length"></span></p>
                </div>
                
                <div>
                    <strong>Conditional Classes:</strong>
                    <div :class="$wire.count > 5 ? 'text-green-600 font-bold' : 'text-gray-600'"
                         class="p-2 border rounded">
                        Count status: <span x-text="$wire.count > 5 ? 'High' : 'Normal'"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reset Button -->
    <div class="flex justify-center">
        <button 
            @click="$wire.reset(); showAdvanced = false"
            class="bg-gray-700 hover:bg-gray-800 text-white font-medium py-2 px-6 rounded-md transition duration-200"
        >
            Reset Everything
        </button>
    </div>

    <div class="mt-6 text-sm text-gray-600">
        <p><strong>Testing Purpose:</strong> This component demonstrates proper Alpine.js integration with Livewire.</p>
        <ul class="mt-2 list-disc list-inside">
            <li>$wire calls to existing Livewire methods and properties</li>
            <li>Proper reactive bindings with x-text and x-show</li>
            <li>Alpine transitions and animations</li>
            <li>Event handling with @click and @keydown</li>
            <li>Entangle for two-way data binding</li>
        </ul>
    </div>
</div>