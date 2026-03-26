<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Item;

class ItemDetail extends Model
{
     protected $fillable = [
        'item_id',
        'description',
        'weight'
    ];

public function item()
{
    return $this->belongsTo(Item::class);
}
}
