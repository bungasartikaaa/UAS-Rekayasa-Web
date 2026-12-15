<?php

use App\Models\Campaign;
use App\Models\Talent;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Storage;

header('Content-Type: text/plain');

echo "Laravel deployment diagnostic\n";
echo 'PHP: '.PHP_VERSION."\n";
echo 'Vendor: '.(file_exists(__DIR__.'/../vendor/autoload.php') ? 'present' : 'missing')."\n";
echo 'APP_KEY: '.(! empty(getenv('APP_KEY')) ? 'set' : 'missing')."\n";
echo 'DB_HOST: '.(! empty(getenv('DB_HOST')) ? 'set' : 'missing')."\n";
echo 'DB_NAME: '.(! empty(getenv('DB_NAME')) ? getenv('DB_NAME') : 'missing')."\n";

$storageRoot = getenv('WASMER_PUBLIC_STORAGE') ?: __DIR__.'/../storage/app/public';

echo 'Storage root: '.$storageRoot."\n";
echo 'Storage dir: '.(is_dir($storageRoot) ? 'present' : 'missing')."\n";

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$campaign = Campaign::query()->latest()->first();
$talent = Talent::query()->latest()->first();

echo 'Latest campaign: '.($campaign?->nama_produk ?: 'none')."\n";
echo 'Campaign photo: '.($campaign?->gambar ?: 'none')."\n";
echo 'Campaign file: '.($campaign?->gambar
    ? (Storage::disk('public')->exists($campaign->gambar) ? 'present' : 'missing')
    : 'none')."\n";
echo 'Campaign URL: '.($campaign?->gambar_url ?: 'none')."\n";
echo 'Campaign blob hash: ';
if ($campaign?->gambar_data) {
    $encoded = str_starts_with($campaign->gambar_data, 'data:')
        ? substr($campaign->gambar_data, strpos($campaign->gambar_data, ',') + 1)
        : $campaign->gambar_data;
    $binary = base64_decode(preg_replace('/\s+/', '', $encoded), true);
    echo $binary !== false ? substr(hash('sha256', $binary), 0, 16) : 'invalid';
} else {
    echo 'none';
}
echo PHP_EOL;

echo 'Latest talent: '.($talent?->nama_talent ?: 'none')."\n";
echo 'Talent photo: '.($talent?->foto ?: 'none')."\n";
echo 'Talent file: '.($talent?->foto
    ? (str_starts_with($talent->foto, 'talents/')
        ? (is_file(rtrim($storageRoot, '/').'/'.$talent->foto) ? 'present' : 'missing')
        : (is_file(public_path($talent->foto)) ? 'present' : 'missing'))
    : 'none')."\n";
echo 'Talent URL: '.($talent?->foto_url ?: 'none')."\n";
