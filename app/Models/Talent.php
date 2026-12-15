<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Talent extends Model
{
    protected $table = 'talents';

    protected $primaryKey = 'id_talent';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_talent',
        'nama_talent',
        'kategori',
        'foto',
        'foto_data',
        'foto_mime',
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

    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        if ($this->foto_data) {
            return url('/talent-photo/'.$this->id_talent);
        }

        if (str_starts_with($this->foto, 'talents/')) {
            if (Storage::disk('public')->exists($this->foto)) {
                $version = $this->updated_at
                    ? $this->updated_at->format('YmdHis')
                    : sha1($this->foto);

                return url('/media/'.$this->foto.'?v='.$version);
            }

            return asset('assets/images/bguas.jpeg');
        }

        return asset($this->foto);
    }
}
