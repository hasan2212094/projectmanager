<?php

namespace App\Models;

use App\Models\Imageprogress;
use Illuminate\Database\Eloquent\Model;

class Persentasi extends Model
{
    protected $table = 'presetasis';
    protected $fillable = [
            'workorder_id',
            'workarea',
            'project',
            'pt_id',
            'user_pm',
            'qty',
            'target_date',
            'actualfinish_date',
            'status_pekerjaan',
            'persentase',
            'keterangan',
            'task_name',
            'pic',
            'activity_detail',
            'bl_start',
            'bl_finish',
            'actual_start',
            'duration',
            'unit'
          ];
          public function workorder()
          {
              return $this->belongsTo(Workorder::class);
          }
          public function pt()
          {
              return $this->belongsTo(NamePT::class);
          }
public function images_progress()
{
    return $this->hasMany(Imageprogress::class, 'presetasi_id');
}
}
