{{-- Transfer Sample --}}
<div class="bg-white shadow rounded-lg p-6 mt-6">
    <h2 class="text-lg font-semibold mb-4">Transfer Sample</h2>
    <form method="POST" action="{{ route('samples.transfer', $sample) }}">
        @csrf
        <div class="flex gap-3 items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Transfer to</label>
                <select name="to_user_id" class="w-full border rounded px-3 py-2">
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <input type="text" name="notes" class="w-full border rounded px-3 py-2"
                       placeholder="Reason for transfer...">
            </div>
            <button type="submit"
                    class="border px-3 py-1 rounded text-sm hover:bg-gray-50 text-green-700 border-green-300">
                Transfer
            </button>
        </div>
    </form>
</div>

<x-app-layout>
<div class="py-8 max-w-4xl mx-auto px-4">

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold font-mono">{{ $sample->sample_code }}</h1>
                <p class="text-gray-500 mt-1">{{ $sample->type }} · Created by {{ $sample->creator->name }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('samples.edit', $sample) }}"
                   class="border px-3 py-1 rounded text-sm hover:bg-gray-50">Edit</a>
                <a href="{{ route('samples.verify', $sample) }}"
                   class="border px-3 py-1 rounded text-sm hover:bg-gray-50 text-green-700 border-green-300">Verify Chain</a>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
            <div>
                <span class="text-gray-500">Status:</span>
                <span class="ml-2 font-medium">{{ ucfirst(str_replace('_', ' ', $sample->status)) }}</span>
            </div>
            <div>
                <span class="text-gray-500">Created:</span>
                <span class="ml-2">{{ $sample->created_at->format('M d, Y H:i') }}</span>
            </div>
            @if($sample->description)
            <div class="col-span-2">
                <span class="text-gray-500">Description:</span>
                <p class="mt-1">{{ $sample->description }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Custody Chain Timeline --}}
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-lg font-semibold mb-4">Custody Chain</h2>

        <div class="space-y-4">
            @foreach($events as $event)
            <div class="flex gap-4">
                <div class="flex flex-col items-center">
                    <div class="w-3 h-3 rounded-full bg-blue-500 mt-1"></div>
                    @if(!$loop->last)
                        <div class="w-0.5 bg-gray-200 flex-1 mt-1"></div>
                    @endif
                </div>
                <div class="pb-4 flex-1">
                    <div class="flex justify-between">
                        <span class="font-medium text-sm capitalize">
                            {{ str_replace('_', ' ', $event->event_type) }}
                        </span>
                        <span class="text-xs text-gray-400">{{ $event->created_at->format('M d, Y H:i') }}</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-0.5">
                        @if($event->fromUser)
                            {{ $event->fromUser->name }} → {{ $event->toUser->name }}
                        @else
                            Assigned to {{ $event->toUser->name }}
                        @endif
                    </p>
                    @if($event->notes)
                        <p class="text-xs text-gray-400 mt-1">{{ $event->notes }}</p>
                    @endif
                    <p class="text-xs font-mono text-gray-300 mt-1 truncate" title="{{ $event->current_hash }}">
                        # {{ $event->current_hash }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
</x-app-layout>