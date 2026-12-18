<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class ConsultationType extends Model
{
    protected $table = 'consultation_types';
    protected $primaryKey = 'consultation_type_id';
    public $timestamps = false;

    protected $fillable = ['name', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function consultations()
    {
        return $this->hasMany(Consultation::class, 'consultation_type_id', 'consultation_type_id');
    }
}