<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gp extends Model
{
    protected $table = 'gp';

    protected $primaryKey = 'datum';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    public function eredmenyek()
    {
        return $this->hasMany(Eredmeny::class, 'datum', 'datum');
    }
}
