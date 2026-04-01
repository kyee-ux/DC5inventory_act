<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use hasFactory;

      protected $fillable = ['name', 'email', 'phone'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
