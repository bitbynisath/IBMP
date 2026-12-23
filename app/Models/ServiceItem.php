<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceItem extends Model
{
    use HasFactory;

    protected $table = 'service_items';
    protected $primaryKey = 'item_id';
    public $timestamps = false;

    protected $fillable = [
        'item_name',
        'item_type',
        'price',
        'total_sessions',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}