<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Add fillable fields if needed
    protected $fillable = [
        'name',
        'price',
        'description',
    ];
}
