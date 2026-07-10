

<x-app-layout>
<div class="py-8 max-w-7xl mx-auto px-4">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Samples</h1>
        <a href="{{ route('samples.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + New Sample
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created By</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($samples as $sample)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-mono text-sm font-semibold">{{ $sample->sample_code }}</td>
                    <td class="px-6 py-4 text-sm">{{ $sample->type }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $sample->status === 'received'    ? 'bg-blue-100 text-blue-800'   : '' }}
                            {{ $sample->status === 'in_progress' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $sample->status === 'analyzed'    ? 'bg-green-100 text-green-800' : '' }}
                            {{ $sample->status === 'archived'    ? 'bg-gray-100 text-gray-600'   : '' }}">
                            {{ ucfirst(str_replace('_', ' ', $sample->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">{{ $sample->creator->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $sample->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('samples.show', $sample) }}" class="text-blue-600 hover:underline">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">No samples yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $samples->links() }}</div>
</div>
</x-app-layout>