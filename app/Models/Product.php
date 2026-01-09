<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasImageCleanup; // tambahkan ini

class Product extends Model
{
    use HasFactory, HasImageCleanup; // tambahkan HasImageCleanup

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'image',
        'title',
        'slug',
        'category_id',
        'content',
        'weight',
        'price',
        'discount',
    ];

    /**
     * Tentukan field gambar yang perlu dihapus otomatis
     */
    public function getImageFields()
    {
        return ['image'];
    }

    /**
     * image accessor
     */
    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? url('/storage/products/' . $value) : null,
        );
    }

    /**
     * Relasi ke Category
     */
    public function category()
{
    return $this->belongsTo(Category::class);
}


    /**
     * Relasi ke Cart
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }
    public function reviews()
{
    return $this->hasMany(Review::class);
}

}
