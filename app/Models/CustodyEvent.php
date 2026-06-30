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
}
