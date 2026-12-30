<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const CATEGORIES = ['Tas', 'Sepatu', 'Jam Tangan', 'Pakaian', 'Aksesori'];

    protected $fillable = ['name', 'price', 'image', 'qty', 'description', 'category'];
}