<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Support\PublicStorage;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'image', 'parent_id', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function taxConfigs()
    {
        return $this->hasMany(TaxConfig::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** URL ảnh danh mục (lưu trên disk public). */
    public function getImageUrlAttribute(): ?string
    {
        return PublicStorage::url($this->image);
    }
}
