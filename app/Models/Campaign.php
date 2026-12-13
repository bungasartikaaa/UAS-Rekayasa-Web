<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $primaryKey = 'id_campaign';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'gambar',
        'nama_produk',
        'brand',
        'nama_campaign',
        'platform',
        'durasi',
        'talent',
        'konsep',
        'brief',
        'target_audiens',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'biaya',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function talents()
    {
        return $this->belongsToMany(
            Talent::class,
            'campaign_talent',
            'id_campaign',
            'id_talent'
        )->withPivot('peran');
    }

    public function getGambarUrlAttribute()
    {
        if (!$this->gambar) {
            return null;
        }

        if (str_starts_with($this->gambar, 'campaigns/')) {
            return asset('storage/' . $this->gambar);
        }

        return asset($this->gambar);
    }
}
