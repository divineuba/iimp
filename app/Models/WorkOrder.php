<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    use HasFactory;

    public function maintenanceTechnician()
    {
        return $this->belongsTo(MaintenanceTechnician::class);
    }

    public function  workOrderLogs(){
        return $this->hasMany(WorkOrderLog::class);
    }
}
