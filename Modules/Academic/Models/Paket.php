<?php

namespace Modules\Academic\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paket extends Model
{
    protected $table = 'pakets';

    protected $fillable = [
        'nama',
        'kode',
    ];

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class, 'paket_id');
    }
}


