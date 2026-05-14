<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class License extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'provider_id',
        'software_name',
        'license_key',
        'start_date',
        'end_date',
        'seats',
        'status',
    ];

    public function provider(){
        return $this->belongsTo(Provider::class);
    }
    
    public function assignments(){
        return $this->hasMany(LicenseAssignment::class);
    }
}
