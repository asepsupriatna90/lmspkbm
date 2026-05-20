<?php

namespace Modules\Academic\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Paket extends Model
{
    use SoftDeletes;
    // TODO: Pakets are structural; ensure any enrollment constraints are validated when soft-deleting.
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


