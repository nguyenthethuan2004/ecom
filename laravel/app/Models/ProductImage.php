<?php

namespace App\Models;

use App\Support\PublicStorage;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = ['product_id', 'image_path', 'sort_order', 'is_primary'];

    protected $casts = ['is_primary' => 'boolean'];

    /**
     * URL hiển thị ảnh: /storage/... (cùng host với trang), qua {@see PublicStorage::url()}.
     * Upload: $file->store('products', 'public') → image_path = "products/xxx.jpg"
     */
    public function getImageUrlAttribute(): ?string
    {
        return PublicStorage::url($this->image_path);
    }

    public function product() { return $this->belongsTo(Product::class); }
}
