<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ItemDetail;

class Item extends Model
{
    protected $fillable = [
        'name',
        'Price',
        'type',
        'image',
        'quantity'
        
    ];

public function detail()
{
    return $this->hasOne(ItemDetail::class);
}
}