<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TechnicalFile extends Model
{
    use HasFactory;

    protected $fillable=[    
        "description", "ownername", "address", "phone_number", "email", "date_of_purchase", "installation_date", "commissioning_date"
    ];

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
