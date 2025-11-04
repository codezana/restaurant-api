<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItems extends Model
{
    use HasFactory;

    protected $guarded = [];

    //relations
    public function order()
    {
        return $this->belongsTo(Orders::class);
    }

    public function menuItem()
    {
        return $this->belongsTo(MenuItems::class);
    }
}
