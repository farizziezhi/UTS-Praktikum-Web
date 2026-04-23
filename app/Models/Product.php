<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    public function categories(): BelongsTo
    {
        return $this->BelongsTo(Category::class);
    }
    protected $fillable = [
        'name',
        'price',
        'stock',
        'description',
        'category_id'
    ];
}
