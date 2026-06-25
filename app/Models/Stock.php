<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;
    protected $fillable = [
        'warehouse_code', 'item_code', 'quantity', 'measurement', 'type', 'remarks', 'user_update'
    ];
}
