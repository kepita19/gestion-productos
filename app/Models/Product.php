<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'price', 'stock'];

    /**
     * Produktu batek berrikuspen asko izan ditzake.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
