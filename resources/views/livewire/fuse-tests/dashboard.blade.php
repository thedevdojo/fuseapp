<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fuse Test Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-4xl font-bold text-gray-800 mb-8 text-center">Fuse Test Dashboard</h1>
            
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-2xl font-semibold text-gray-700 mb-4">About This Test Suite</h2>
                <p class="text-gray-600 mb-4">
                    This test application validates the Fuse static analysis package's capabilities. 
                    It includes correctly implemented components (control group) and intentionally flawed components (test cases).
                </p>
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
                    <h3 class="font-semibold text-blue-800">Running Fuse Analysis</h3>
                    <p class="text-blue-700 mt-2">
                        To test Fuse on these components, run: <code class="bg-blue-100 px-2 py-1 rounded">php artisan fuse:check</code>
                    </p>
                </div>
            </div>

            <!-- Control Components Section -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-2xl font-semibold text-green-700 mb-4">✅ Control Components</h2>
                <p class="text-gray-600 mb-4">These components are correctly implemented and should pass all Fuse checks.</p>
                
                <div class="grid md:grid-cols-3 gap-4">
                    <a href="{{ route('fuse-tests.control.simple-form') }}" 
                       class="block p-4 border border-green-200 rounded-lg hover:bg-green-50 transition-colors">
                        <h3 class="font-semibold text-green-800">Simple Form</h3>
                        <p class="text-sm text-gray-600 mt-2">Basic wire:model and wire:click usage</p>
                    </a>
                    
                    <a href="{{ route('fuse-tests.control.event-dispatcher') }}" 
                       class="block p-4 border border-green-200 rounded-lg hover:bg-green-50 transition-colors">
                        <h3 class="font-semibold text-green-800">Event Dispatcher</h3>
                        <p class="text-sm text-gray-600 mt-2">Correct event dispatching and listening</p>
                    </a>
                    
                    <a href="{{ route('fuse-tests.control.alpine-integration') }}" 
                       class="block p-4 border border-green-200 rounded-lg hover:bg-green-50 transition-colors">
                        <h3 class="font-semibold text-green-800">Alpine Integration</h3>
                        <p class="text-sm text-gray-600 mt-2">Proper $wire usage in Alpine.js</p>
                    </a>
                </div>
            </div>

            <!-- Error Components Section -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-2xl font-semibold text-red-700 mb-4">❌ Error Components</h2>
                <p class="text-gray-600 mb-4">These components contain intentional errors to test Fuse detection capabilities.</p>
                
                <div class="grid md:grid-cols-2 gap-4">
                    <a href="{{ route('fuse-tests.errors.broken-bindings') }}" 
                       class="block p-4 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                        <h3 class="font-semibold text-red-800">Broken Bindings</h3>
                        <p class="text-sm text-gray-600 mt-2">Invalid wire:model and wire:click bindings</p>
                    </a>
                    
                    <a href="{{ route('fuse-tests.errors.bad-events') }}" 
                       class="block p-4 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                        <h3 class="font-semibold text-red-800">Bad Events</h3>
                        <p class="text-sm text-gray-600 mt-2">Event/listener mismatches and typos</p>
                    </a>
                    
                    <a href="{{ route('fuse-tests.errors.method-issues') }}" 
                       class="block p-4 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                        <h3 class="font-semibold text-red-800">Method Issues</h3>
                        <p class="text-sm text-gray-600 mt-2">Visibility and signature problems</p>
                    </a>
                    
                    <a href="{{ route('fuse-tests.errors.dead-code') }}" 
                       class="block p-4 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                        <h3 class="font-semibold text-red-800">Dead Code</h3>
                        <p class="text-sm text-gray-600 mt-2">Unused properties and methods</p>
                    </a>
                </div>
            </div>

            <!-- Todo Application Section -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-2xl font-semibold text-blue-700 mb-4">📝 Todo Application</h2>
                <p class="text-gray-600 mb-4">A realistic multi-component application for comprehensive Fuse testing.</p>
                
                <div class="grid md:grid-cols-3 gap-4">
                    <a href="{{ route('fuse-tests.todo.list') }}" 
                       class="block p-4 border border-blue-200 rounded-lg hover:bg-blue-50 transition-colors">
                        <h3 class="font-semibold text-blue-800">Todo List</h3>
                        <p class="text-sm text-gray-600 mt-2">Main todo management component</p>
                    </a>
                    
                    <a href="{{ route('fuse-tests.todo.item') }}" 
                       class="block p-4 border border-blue-200 rounded-lg hover:bg-blue-50 transition-colors">
                        <h3 class="font-semibold text-blue-800">Todo Item</h3>
                        <p class="text-sm text-gray-600 mt-2">Individual todo item handling</p>
                    </a>
                    
                    <a href="{{ route('fuse-tests.todo.form') }}" 
                       class="block p-4 border border-blue-200 rounded-lg hover:bg-blue-50 transition-colors">
                        <h3 class="font-semibold text-blue-800">Todo Form</h3>
                        <p class="text-sm text-gray-600 mt-2">Add/edit todo functionality</p>
                    </a>
                </div>
            </div>

            <!-- Instructions Section -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-semibold text-gray-700 mb-4">🚀 Testing Instructions</h2>
                <div class="space-y-4">
                    <div>
                        <h3 class="font-semibold text-gray-800">1. Analyze All Components</h3>
                        <code class="block bg-gray-100 p-2 rounded mt-2">php artisan fuse:check</code>
                    </div>
                    
                    <div>
                        <h3 class="font-semibold text-gray-800">2. Analyze Specific Directory</h3>
                        <code class="block bg-gray-100 p-2 rounded mt-2">php artisan fuse:check resources/views/livewire/fuse-tests/control</code>
                    </div>
                    
                    <div>
                        <h3 class="font-semibold text-gray-800">3. Analyze Single Component</h3>
                        <code class="block bg-gray-100 p-2 rounded mt-2">php artisan fuse:check resources/views/livewire/fuse-tests/errors/broken-bindings.blade.php</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>