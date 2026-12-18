<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class LicenceDocument extends Model
{
    protected $table = 'licence_documents';
    protected $primaryKey = 'document_id';
    public $timestamps = false;

    protected $fillable = [
        'licence_id', 'document_name', 'file_url', 'verification_status',
        'remarks', 'verified_by', 'collected_at',
    ];

    protected $casts = ['collected_at' => 'datetime'];

    public function licence()
    {
        return $this->belongsTo(LicenceApplication::class, 'licence_id', 'licence_id');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(Staff::class, 'verified_by', 'staff_id');
    }
}