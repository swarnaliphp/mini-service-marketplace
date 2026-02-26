<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
     protected $fillable = [
        'name',
        'slug',
        'status',
    ];

    
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }

    public function services()
{
    return $this->hasMany(Service::class)
                ->where('status', 'active');
}
}
