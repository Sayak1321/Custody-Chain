<?php

namespace App\Http\Controllers;

use App\Models\Sample;
use App\Models\CustodyEvent;
use App\Models\User;
use Illuminate\Http\Request;

class SampleController extends Controller
{
    public function index()
    {
        $samples = Sample::with('creator')->latest()->paginate(15);
        return view('samples.index', compact('samples'));
    }

    public function create()
    {
        return view('samples.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sample_code' => 'required|string|unique:samples,sample_code',
            'type'        => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        $sample = Sample::create([
            'sample_code' => $validated['sample_code'],
            'type'        => $validated['type'],
            'description' => $validated['description'] ?? null,
            'status'      => 'received',
            'created_by'  => auth()->id(),
        ]);

        CustodyEvent::createChained([
            'sample_id'  => $sample->id,
            'event_type' => 'created',
            'to_user_id' => auth()->id(),
            'notes'      => 'Sample created and entered into system.',
        ]);

        return redirect()->route('samples.show', $sample)
            ->with('success', 'Sample created successfully.');
    }

    public function transfer(Request $request, Sample $sample)
    {
        $validated = $request->validate([
           'to_user_id' => 'required|exists:users,id',
           'notes'      => 'nullable|string|max:500',
        ]);

        CustodyEvent::createChained([
          'sample_id'    => $sample->id,
          'event_type'   => 'transferred',
          'from_user_id' => auth()->id(),
          'to_user_id'   => $validated['to_user_id'],
          'notes'        => $validated['notes'] ?? null,
       ]);

        return redirect()->route('samples.show', $sample)
           ->with('success', 'Sample transferred successfully.');
        }

    public function show(Sample $sample)
    {
       $events = $sample->custodyEvents()
          ->with(['fromUser', 'toUser'])
          ->orderBy('id')
          ->get();

        $users = User::orderBy('name')->get();

    return view('samples.show', compact('sample', 'events', 'users'));
   }

    public function edit(Sample $sample)
    {
        return view('samples.edit', compact('sample'));
    }

    public function update(Request $request, Sample $sample)
    {
        $validated = $request->validate([
            'type'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'status'      => 'required|in:received,in_progress,analyzed,archived',
        ]);

        $oldStatus = $sample->status;
        $sample->update($validated);

        if ($oldStatus !== $validated['status']) {
            CustodyEvent::createChained([
                'sample_id'    => $sample->id,
                'event_type'   => 'status_changed',
                'from_user_id' => auth()->id(),
                'to_user_id'   => auth()->id(),
                'notes'        => "Status changed from {$oldStatus} to {$validated['status']}.",
            ]);
        }

        return redirect()->route('samples.show', $sample)
            ->with('success', 'Sample updated.');
    }

    public function destroy(Sample $sample)
    {
        $sample->delete();
        return redirect()->route('samples.index')
            ->with('success', 'Sample deleted.');
    }

    public function verify(Sample $sample)
{
    $events = $sample->custodyEvents()->orderBy('id')->get();
    $results = [];
    $chainBroken = false;

    foreach ($events as $index => $event) {
        $expectedPreviousHash = $index === 0 ? null : $events[$index - 1]->current_hash;

        $dataToHash =
            $event->sample_id .
            $event->event_type .
            ($event->from_user_id ?? 'null') .
            $event->to_user_id .
            $event->created_at .
            ($event->notes ?? '') .
            ($expectedPreviousHash ?? 'null');

        $recomputedHash = hash('sha256', $dataToHash);
        $hashMatches = $recomputedHash === $event->current_hash;
        $previousHashMatches = $event->previous_hash === $expectedPreviousHash;

        $status = ($hashMatches && $previousHashMatches) ? 'valid' : 'tampered';
        if ($status === 'tampered') $chainBroken = true;

        $results[] = [
            'event'                => $event,
            'status'               => $status,
            'hash_matches'         => $hashMatches,
            'previous_hash_matches'=> $previousHashMatches,
            'recomputed_hash'      => $recomputedHash,
        ];
    }

    return view('samples.verify', compact('sample', 'results', 'chainBroken'));
    }
}