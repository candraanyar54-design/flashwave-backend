<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasImageCleanup;

class Slider extends Model
{
    use HasFactory, HasImageCleanup;

    protected $fillable = [
        'image',
        'link',
    ];

    /**
     * Fungsi untuk menentukan field gambar
     * (ini dibutuhkan oleh trait HasImageCleanup)
     */
    public function getImageFields()
    {
        return ['image'];
    }

    /**
     * Accessor untuk image (menampilkan URL penuh)
     */
    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? url('/storage/sliders/' . $value) : null,
        );
    }
}
