<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Imageprogress extends Model
{
    protected $fillable = 
    ['presetasi_id', 'image_path'];

   public function persentasi()
{
    return $this->belongsTo(Persentasi::class, 'presetasi_id');
}
}
