<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devices extends Model
{
    use HasFactory;

    protected $fillable = [
        "name", "code", "serial_number", "model", "unit_id", "department_id"
    ];

    public function department(){
        return $this->hasOne('App\Models\Department', 'id', 'department_id');
    }
    
    
    public function unit(){
        return $this->hasOne('App\Models\Unit', 'id', 'unit_id');
    }

    public function technicalfile(){
        return $this->hasOne('App\Models\TechnicalFile', 'device_id', 'id');
    }

    public function workRequests()
    {
        return $this->hasMany(WorkRequest::class);
    }
}
