<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustodyEvent extends Model
{
    protected $fillable = [
        'sample_id',
        'event_type',
        'from_user_id',
        'to_user_id',
        'notes',
        'previous_hash',
        'current_hash',
        'created_at',
    ];

    protected $casts = [
    'created_at' => 'datetime',
    ];

    public function sample()
    {
        return $this->belongsTo(Sample::class);
    }
    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }
    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
    public $timestamps = false;

    public static function createChained(array $data): CustodyEvent
{
    $sampleId = $data['sample_id'];

    $lastEvent = self::where('sample_id', $sampleId)
        ->orderBy('id', 'desc')
        ->first();

    $previousHash = $lastEvent ? $lastEvent->current_hash : null;

    $timestamp = now();

    $dataToHash =
        $sampleId .
        $data['event_type'] .
        ($data['from_user_id'] ?? 'null') .
        $data['to_user_id'] .
        $timestamp .
        ($data['notes'] ?? '') .
        ($previousHash ?? 'null');

    $currentHash = hash('sha256', $dataToHash);

    return self::create([
        'sample_id'    => $sampleId,
        'event_type'   => $data['event_type'],
        'from_user_id' => $data['from_user_id'] ?? null,
        'to_user_id'   => $data['to_user_id'],
        'notes'        => $data['notes'] ?? null,
        'previous_hash'=> $previousHash,
        'current_hash' => $currentHash,
        'created_at'   => $timestamp,
    ]);
}
}
