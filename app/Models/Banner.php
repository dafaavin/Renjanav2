<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'banner_key',
        'banner_file',
    ];

    /**
     * Get the URL for the banner image.
     *
     * @return string
     */
    public function getBannerUrlAttribute()
    {
        return asset('storage/' . $this->banner_file);
    }
}
