<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fruit extends Model
{
    /** @use HasFactory<\Database\Factories\FruitFactory> */
    use HasFactory;

    protected $fillable = [
        'fruit_name',
        'category',
        'price_per_kilogram',
        'stock_quantity',
        'description',
        'availability',
    ];

    // const mapping

    const CATEGORY_CITRUS = 'citrus';
    const CATEGORY_BERRY = 'berry';

    const CATEGORIES = [
        self::CATEGORY_CITRUS => 'Citrus',  
        self::CATEGORY_BERRY => 'Berry',  
    ];

    const AVAILABILITY_AVAILABLE = 'available';
    const AVAILABILITY_UNAVAILABLE = 'unavailable';

    const AVAILABILITIES = [
        self::AVAILABILITY_AVAILABLE => 'Available',  
        self::AVAILABILITY_UNAVAILABLE => 'Unavailable',  
    ];

    // scope (enums)

    public function scopeCategoryIs (Builder $query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeAvailabilityIs (Builder $query, string $availability)
    {
        return $query->where('availability', $availability);
    }
}
