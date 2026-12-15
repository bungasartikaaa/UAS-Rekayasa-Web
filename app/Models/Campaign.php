<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Campaign extends Model
{
    protected $table = 'campaigns';

    protected $primaryKey = 'id_campaign';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_campaign',
        'gambar',
        'gambar_data',
        'gambar_mime',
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
        if (! $this->gambar) {
            return null;
        }

        if ($this->gambar_data) {
            $binary = base64_decode(
                str_starts_with($this->gambar_data, 'data:')
                    ? substr($this->gambar_data, strpos($this->gambar_data, ',') + 1)
                    : $this->gambar_data,
                true
            );

            $version = $binary !== false
                ? substr(hash('sha256', $binary), 0, 16)
                : ($this->updated_at?->format('YmdHis') ?? $this->id_campaign);

            return url('/campaign-image/'.$this->id_campaign.'?v='.$version);
        }

        if (str_starts_with($this->gambar, 'campaigns/')) {
            if (Storage::disk('public')->exists($this->gambar)) {
                $version = $this->updated_at
                    ? $this->updated_at->format('YmdHis')
                    : sha1($this->gambar);

                return url('/media/'.$this->gambar.'?v='.$version);
            }

            return asset('assets/images/bguas.jpeg');
        }

        return asset($this->gambar);
    }

    public function getGambarPdfDataAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        $disk = Storage::disk('public');
        $contents = null;

        if ($disk->exists($this->gambar)) {
            $contents = $disk->get($this->gambar);
        } else {
            $publicPath = public_path($this->gambar);

            if (is_file($publicPath)) {
                $contents = file_get_contents($publicPath);
            }
        }

        if ($contents === null || $contents === false) {
            return null;
        }

        $imageInfo = getimagesizefromstring($contents);

        if ($imageInfo === false) {
            return null;
        }

        $mimeType = $imageInfo['mime'];
        $supportedTypes = ['image/jpeg', 'image/png'];

        if ($mimeType === 'image/webp' && function_exists('imagecreatefromwebp') && function_exists('imagejpeg')) {
            $webp = imagecreatefromstring($contents);

            if ($webp !== false) {
                ob_start();
                imagejpeg($webp, null, 90);
                $contents = ob_get_clean();
                imagedestroy($webp);
                $mimeType = 'image/jpeg';
            }
        }

        if (! in_array($mimeType, $supportedTypes, true)) {
            return null;
        }

        return 'data:'.$mimeType.';base64,'.base64_encode($contents);
    }
}
