<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemsTableSeeder extends Seeder
{
public function run()
{
    // Products
    DB::table('hot_products')->get()->each(function ($p) {
        DB::table('items')->insert([
            'name' => $p->name,
            'price' => $p->Price,
            'type' => 'Hot_product',
            'quantity' => 1,
            'image' => $p->image,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    });

    // Vegetables
    DB::table('vegetables')->get()->each(function ($v) {
        DB::table('items')->insert([
            'name' => $v->name,
            'price' => $v->Price,
            'type' => 'vegetable',
            'quantity' => 1,
            'image' => $v->image,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    });

    // Cars (optional)
    DB::table('cars')->get()->each(function ($c) {
        DB::table('items')->insert([
            'name' => $c->name,
            'price' => $c->Price,
            'type' => 'car',
            'quantity' => 1,
            'image' => $c->image,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    });
}


   
    
}
