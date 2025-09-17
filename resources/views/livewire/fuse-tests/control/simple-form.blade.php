<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Validate;

new class extends Component
{
    #[Validate('required|string|max:255')]
    public string $name = '';
    
    #[Validate('required|email|max:255')]
    public string $email = '';
    
    #[Validate('required|string|max:1000')]
    public string $message = '';
    
    public string $status = '';

    public function submit(): void
    {
        $this->validateInput();
        
        // Simulate form submission
        $this->status = 'Form submitted successfully!';
        
        // Reset form after successful submission
        $this->clear();
    }

    public function clear(): void
    {
        $this->reset(['name', 'email', 'message']);
        $this->status = 'Form cleared.';
    }

    public function validateInput(): void
    {
        $this->validate();
    }
}; ?>

<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Simple Form Component</h2>
    
    @if($status)
        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ $status }}
        </div>
    @endif

    <form wire:submit="submit" class="space-y-4">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
            <input 
                type="text" 
                id="name"
                wire:model="name" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter your name"
            >
            @error('name') 
                <span class="text-red-500 text-sm">{{ $message }}</span> 
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input 
                type="email" 
                id="email"
                wire:model="email" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter your email"
            >
            @error('email') 
                <span class="text-red-500 text-sm">{{ $message }}</span> 
            @enderror
        </div>

        <div>
            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message</label>
            <textarea 
                id="message"
                wire:model="message" 
                rows="4"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter your message"
            ></textarea>
            @error('message') 
                <span class="text-red-500 text-sm">{{ $message }}</span> 
            @enderror
        </div>

        <div class="flex space-x-3">
            <button 
                type="submit"
                class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200"
            >
                Submit
            </button>
            
            <button 
                type="button"
                wire:click="clear"
                class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-md transition duration-200"
            >
                Clear
            </button>
        </div>
    </form>

    <div class="mt-6 text-sm text-gray-600">
        <p><strong>Testing Purpose:</strong> This component demonstrates correct wire:model and wire:click usage with proper validation.</p>
        <ul class="mt-2 list-disc list-inside">
            <li>wire:model bindings map to existing public properties</li>
            <li>wire:click bindings map to existing public methods</li>
            <li>Proper validation attributes and form handling</li>
        </ul>
    </div>
</div>