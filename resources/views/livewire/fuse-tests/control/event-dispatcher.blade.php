<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;

new class extends Component
{
    public string $status = 'Ready to send notifications';
    public array $data = [];
    public string $notificationMessage = '';
    public int $notificationCount = 0;

    public function sendNotification(): void
    {
        if (empty($this->notificationMessage)) {
            $this->status = 'Please enter a notification message';
            return;
        }

        $this->notificationCount++;
        
        $eventData = [
            'message' => $this->notificationMessage,
            'count' => $this->notificationCount,
            'timestamp' => now()->format('Y-m-d H:i:s')
        ];

        // Dispatch event with proper parameters
        $this->dispatch('notification-sent', $eventData);
        
        $this->data[] = $eventData;
        $this->status = "Notification #{$this->notificationCount} sent successfully!";
        $this->notificationMessage = '';
    }

    #[On('external-update')]
    public function handleResponse($type, $payload = null): void
    {
        $this->status = "Received external update: {$type}";
        
        if ($payload) {
            $this->data[] = [
                'type' => 'external-update',
                'payload' => $payload,
                'timestamp' => now()->format('Y-m-d H:i:s')
            ];
        }
    }

    public function clearData(): void
    {
        $this->data = [];
        $this->notificationCount = 0;
        $this->status = 'Data cleared. Ready to send notifications';
    }

    public function simulateExternalUpdate(): void
    {
        // Simulate receiving an external update
        $this->handleResponse('simulation', ['source' => 'manual', 'value' => rand(1, 100)]);
    }
}; ?>

<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Event Dispatcher Component</h2>
    
    <div class="mb-4 p-3 bg-blue-100 border border-blue-400 text-blue-700 rounded">
        <strong>Status:</strong> {{ $status }}
    </div>

    <div class="space-y-4">
        <!-- Notification Form -->
        <div class="border rounded-lg p-4">
            <h3 class="text-lg font-semibold mb-3">Send Notification</h3>
            <div class="flex space-x-3">
                <input 
                    type="text" 
                    wire:model="notificationMessage"
                    placeholder="Enter notification message"
                    class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                <button 
                    wire:click="sendNotification"
                    class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-md transition duration-200"
                >
                    Send
                </button>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex space-x-3">
            <button 
                wire:click="simulateExternalUpdate"
                class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200"
            >
                Simulate External Update
            </button>
            
            <button 
                wire:click="clearData"
                class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-md transition duration-200"
            >
                Clear Data
            </button>
        </div>

        <!-- Event Log -->
        @if(count($data) > 0)
            <div class="border rounded-lg p-4">
                <h3 class="text-lg font-semibold mb-3">Event Log ({{ count($data) }} events)</h3>
                <div class="space-y-2 max-h-64 overflow-y-auto">
                    @foreach($data as $index => $event)
                        <div class="bg-gray-50 p-3 rounded border-l-4 border-blue-400">
                            <div class="text-sm text-gray-600">{{ $event['timestamp'] ?? 'No timestamp' }}</div>
                            @if(isset($event['message']))
                                <div><strong>Message:</strong> {{ $event['message'] }}</div>
                                <div><strong>Count:</strong> {{ $event['count'] }}</div>
                            @elseif(isset($event['type']))
                                <div><strong>Type:</strong> {{ $event['type'] }}</div>
                                @if(isset($event['payload']))
                                    <div><strong>Payload:</strong> {{ json_encode($event['payload']) }}</div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="mt-6 text-sm text-gray-600">
        <p><strong>Testing Purpose:</strong> This component demonstrates correct event dispatching and listening patterns.</p>
        <ul class="mt-2 list-disc list-inside">
            <li>Dispatches 'notification-sent' event with proper parameters</li>
            <li>Listens for 'external-update' event with #[On] attribute</li>
            <li>Event listener method signature matches dispatched parameters</li>
            <li>Proper event handling and data flow</li>
        </ul>
    </div>
</div>

<script>
    // Listen for the notification-sent event to demonstrate event flow
    document.addEventListener('livewire:init', () => {
        Livewire.on('notification-sent', (eventData) => {
            console.log('Notification event received:', eventData);
            
            // You could dispatch this to other components or handle it globally
            // For demo purposes, we'll just log it
        });
    });
</script>