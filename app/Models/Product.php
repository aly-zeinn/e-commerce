<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'name_ar',
        'description',
        'description_ar',
        'price',
        'old_price',
        'sku',
        'image',
        'pdf',
        'stock',
        'category',
        'category_id',
        'order',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'stock' => 'integer',
        'order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    public function getCategoryNameAttribute()
    {
        $locale = app()->getLocale();
        
        // If category relationship is loaded and it's a Category model instance
        if ($this->relationLoaded('category') && $this->category instanceof Category) {
            return ($locale == 'ar' && $this->category->name_ar) ? $this->category->name_ar : $this->category->name;
        }
        
        // If category_id exists, try to get the category name
        if ($this->category_id) {
            $category = Category::find($this->category_id);
            if ($category) {
                return ($locale == 'ar' && $category->name_ar) ? $category->name_ar : $category->name;
            }
        }
        
        // Fall back to the old 'category' string field if it exists
        if (isset($this->attributes['category']) && is_string($this->attributes['category']) && !empty($this->attributes['category'])) {
            return $this->attributes['category'];
        }
        
        return $locale == 'ar' ? 'غير مصنف' : 'Uncategorized';
    }
}