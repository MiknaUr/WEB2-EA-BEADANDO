<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eredmeny extends Model
{
    protected $table = 'eredmeny';

    public $timestamps = false;

    public function pilota()
    {
        return $this->belongsTo(Pilota::class, 'pilotaaz', 'az');
    }

    public function gp()
    {
        return $this->belongsTo(Gp::class, 'datum', 'datum');
    }
}
