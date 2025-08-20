<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $guarded = [];


    public function scopePublished()
    {
        return $this->whereNotNull('published_at');
    }


    public function priceInFormat()
    {
        return (float) number_format($this->price/100, 2);
    }
}
