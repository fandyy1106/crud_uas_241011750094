<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $primaryKey = 'id_campaign';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_campaign',
        'gambar',
        'nama_produk',
        'platform',
        'durasi',
        'biaya',
    ];

    public function getRouteKeyName(): string
    {
        return 'id_campaign';
    }
}
