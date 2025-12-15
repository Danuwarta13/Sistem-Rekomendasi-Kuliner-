<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Kuliner extends Model
{
    protected $guarded = [''];

    public function getFotoUrlAttribute()
    {
        // Jika berupa URL eksternal
        if (Str::startsWith($this->link_foto, ['http://', 'https://'])) {
            return $this->link_foto;
        }

        // Jika berupa path lokal
        return Storage::url($this->link_foto);
    }
}