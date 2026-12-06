<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One line of the specification table on the product page, for example ("Chip", "Apple A16 Bionic").
 */
class ProductSpecification extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'label',
        'value',
        'sort_order',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
