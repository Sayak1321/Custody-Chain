<x-app-layout>
<div class="py-8 max-w-4xl mx-auto px-4">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Chain Verification: {{ $sample->sample_code }}</h1>
        <a href="{{ route('samples.show', $sample) }}" class="text-sm text-blue-600 hover:underline">← Back</a>
    </div>

    <div class="mb-6 p-4 rounded-lg {{ $chainBroken ? 'bg-red-50 border border-red-300' : 'bg-green-50 border border-green-300' }}">
        <p class="font-semibold {{ $chainBroken ? 'text-red-700' : 'text-green-700' }}">
            {{ $chainBroken ? '⚠ Chain integrity FAILED — tampering detected!' : '✓ Chain integrity verified — all events are authentic.' }}
        </p>
    </div>

    <div class="space-y-4">
        @foreach($results as $i => $result)
        <div class="bg-white shadow rounded-lg p-5 border-l-4 {{ $result['status'] === 'valid' ? 'border-green-400' : 'border-red-500' }}">
            <div class="flex justify-between items-start">
                <div>
                    <span class="font-semibold capitalize">Event #{{ $i + 1 }}: {{ str_replace('_', ' ', $result['event']->event_type) }}</span>
                    <span class="ml-3 text-xs px-2 py-0.5 rounded-full {{ $result['status'] === 'valid' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ strtoupper($result['status']) }}
                    </span>
                </div>
                <span class="text-xs text-gray-400">{{ $result['event']->created_at->format('M d, Y H:i') }}</span>
            </div>

            <div class="mt-3 text-xs font-mono space-y-1">
                <div class="flex gap-2">
                    <span class="text-gray-400 w-36 shrink-0">Stored hash:</span>
                    <span class="{{ $result['hash_matches'] ? 'text-gray-600' : 'text-red-600 font-bold' }}">
                        {{ $result['event']->current_hash }}
                    </span>
                </div>
                <div class="flex gap-2">
                    <span class="text-gray-400 w-36 shrink-0">Recomputed hash:</span>
                    <span class="{{ $result['hash_matches'] ? 'text-green-600' : 'text-red-600 font-bold' }}">
                        {{ $result['recomputed_hash'] }}
                    </span>
                </div>
                @if(!$result['previous_hash_matches'])
                <div class="text-red-600 mt-1">⚠ Previous hash link is broken</div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
</x-app-layout>