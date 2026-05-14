<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Employee extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'user_id',
        'area',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
