<?php

namespace App\Models;

use App\Support\PublicStorage;
use Illuminate\Database\Eloquent\Model;

class ReviewImage extends Model
{
    protected $fillable = ['review_id', 'image_path'];

    public function getImageUrlAttribute(): ?string
    {
        return PublicStorage::url($this->image_path);
    }

    public function review() { return $this->belongsTo(Review::class); }
}
