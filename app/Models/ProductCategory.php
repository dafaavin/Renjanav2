<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductCategory extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'product_categories';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'category_name',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the products for the category.
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    /**
     * Scope a query to search by category name.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('category_name', 'like', '%' . $search . '%');
    }

    /**
     * Get the formatted category name.
     */
    public function getFormattedNameAttribute()
    {
        return ucwords($this->category_name);
    }
}
