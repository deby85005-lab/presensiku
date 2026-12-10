<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Person extends Model
{
    protected $table = 'people';

    protected $fillable = [
        'identity_number',
        'name',
        'category',
        'department',
        'email',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
}