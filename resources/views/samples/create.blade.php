<x-app-layout>
<div class="py-8 max-w-2xl mx-auto px-4">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">New Sample</h1>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('samples.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Sample Code</label>
                <input type="text" name="sample_code" value="{{ old('sample_code') }}"
                       class="w-full border rounded px-3 py-2 @error('sample_code') border-red-500 @enderror">
                @error('sample_code')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                <input type="text" name="type" value="{{ old('type') }}"
                       class="w-full border rounded px-3 py-2 @error('type') border-red-500 @enderror"
                       placeholder="e.g. blood, tissue, urine">
                @error('type')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Description (optional)</label>
                <textarea name="description" rows="3"
                          class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                    Create Sample
                </button>
                <a href="{{ route('samples.index') }}"
                   class="px-5 py-2 rounded border hover:bg-gray-50">Cancel</a>
            </div>
        </form>
    </div>
</div>
</x-app-layout>