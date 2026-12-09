<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CodeSequence extends Model
{
    use HasFactory;

    protected $fillable = [
        'record_type',
        'prefix',
        'number_length',
        'last_number',
    ];
}
