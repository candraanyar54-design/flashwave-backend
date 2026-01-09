<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait HasImageCleanup
{
    public static function bootHasImageCleanup()
    {
        static::updating(function ($model) {
            $imageField = $model->getImageFieldName();
            $oldFile = $model->getOriginal($imageField);
            $newFile = $model->$imageField;

            if ($oldFile && $oldFile !== $newFile && Storage::exists('public/' . $model->getImageFolder() . '/' . $oldFile)) {
                Storage::delete('public/' . $model->getImageFolder() . '/' . $oldFile);
            }
        });

        static::deleting(function ($model) {
            $imageField = $model->getImageFieldName();
            $file = $model->$imageField;

            if ($file && Storage::exists('public/' . $model->getImageFolder() . '/' . $file)) {
                Storage::delete('public/' . $model->getImageFolder() . '/' . $file);
            }
        });
    }

    /**
     * Default nama kolom gambar.
     */
    protected function getImageFieldName()
    {
        return property_exists($this, 'imageFieldName') ? $this->imageFieldName : 'image';
    }

    /**
     * Default folder penyimpanan.
     */
    protected function getImageFolder()
    {
        return property_exists($this, 'imageFolder') ? $this->imageFolder : 'uploads';
    }
}
