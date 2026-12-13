<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Talent extends Model
{
    protected $table = 'talents';

    protected $primaryKey = 'id_talent';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'nama_talent',
        'kategori',
        'foto',
        'kontak',
        'deskripsi',
    ];

    public function campaigns()
    {
        return $this->belongsToMany(
            Campaign::class,
            'campaign_talent',
            'id_talent',
            'id_campaign'
        )->withPivot('peran');
    }

    public function getFotoUrlAttribute()
    {
        if (!$this->foto) {
            return null;
        }

        if (str_starts_with($this->foto, 'talents/')) {
            return asset('storage/' . $this->foto);
        }

        return asset($this->foto);
    }
}
