<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NamePT extends Model
{
    protected $fillable = ['name'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function workorders()
    {
        return $this->hasMany(Workorder::class);
    }

    public function presetasis()
    {
        return $this->hasMany(Persentasi::class);
    }
}
