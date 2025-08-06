<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $table = 'products';

    protected $primaryKey = 'product_id';

    protected $fillable = ['name', 'description', 'price', 'stock', 'size', 'image', 'gender_fk'];

    public function gender(): BelongsTo
    {
        return $this->belongsTo(Gender::class, 'gender_fk', 'gender_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            Category::class,
            'products_have_categories',
            'product_fk',
            'category_fk',
            'product_id',
            'category_id'
        );
    }
}
