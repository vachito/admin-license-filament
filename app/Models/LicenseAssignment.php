<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class LicenseAssignment extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'license_id',
        'employee_id',
        'assigned_by',
        'assigned_at',
        'returned_at',
        'active'
    ];

    public function license()
    {
        return $this->belongsTo(License::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class,'employee_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}