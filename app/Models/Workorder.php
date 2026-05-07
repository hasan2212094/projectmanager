<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workorder extends Model
{
    protected $fillable = ['nomer', 'pt_id'];

    public function pt()
    {
        return $this->belongsTo(NamePT::class);
    }
    public function presetasis()
    {
        return $this->hasMany(Persentasi::class);
    }
}
