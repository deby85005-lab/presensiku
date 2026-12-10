<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    protected $fillable = [
        'person_id',
        'request_date',
        'type',
        'reason',
        'status',
    ];

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }
}