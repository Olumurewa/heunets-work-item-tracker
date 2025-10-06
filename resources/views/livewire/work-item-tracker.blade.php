<div class="max-w-7xl mx-auto py-12 sm:px-6 lg:px-8">
    <div class="space-y-6">
        <!-- Form Section -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold mb-4">Add New Work Item</h3>
            <form wire:submit="save" class="space-y-4">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">
                        Title
                    </label>
                    <input
                        type="text"
                        id="title"
                        wire:model="title"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        required
                    >
                    @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">
                        Description
                    </label>
                    <textarea
                        id="description"
                        wire:model="description"
                        rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        required
                    ></textarea>
                    @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <button
                    type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                    Create Work Item
                </button>
            </form>
        </div>

        <!-- Work Items List -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold mb-4">Work Items ({{ count($workItems) }})</h3>
            @if(count($workItems) === 0)
                <p class="text-gray-500 text-center py-8">No work items yet. Create one above!</p>
            @else
                <div class="space-y-4">
                    @foreach($workItems as $item)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <h4 class="text-lg font-medium text-gray-900 mb-2">{{ $item->title }}</h4>
                            <p class="text-gray-600 mb-2">{{ $item->description }}</p>
                            <div class="text-sm text-gray-500">
                                Created: {{ $item->created_at->format('M d, Y') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
