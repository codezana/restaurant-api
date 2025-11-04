<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function table()
    {
        return $this->belongsTo(Tables::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customers::class);
    }
}
