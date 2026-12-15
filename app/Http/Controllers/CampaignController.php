<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Talent;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CampaignController extends Controller
{
    // Menampilkan data campaign
    public function index(Request $request)
    {
        $campaigns = Campaign::when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('nama_campaign', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('platform', 'like', "%{$search}%");
            });
        })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.campaigns.index', compact('campaigns'));
    }

    // Form tambah
    public function create()
    {
        $talents = Talent::orderBy('nama_talent')->get();

        return view('admin.campaigns.form', compact('talents'));
    }

    // Membuat ID campaign
    private function generateCampaignId(): string
    {
        $lastCampaign = Campaign::where('id_campaign', 'like', 'CMP-%')
            ->orderByRaw('CAST(SUBSTRING(id_campaign, 5) AS UNSIGNED) DESC')
            ->first();

        $number = $lastCampaign
            ? ((int) substr($lastCampaign->id_campaign, 4)) + 1
            : 1;

        return 'CMP-'.str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    // Menyimpan campaign
    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand' => 'nullable|string|max:150',
            'nama_campaign' => 'nullable|string|max:150',
            'nama_produk' => 'required|string|max:255',
            'platform' => 'required|string|max:100',
            'durasi' => 'required|string|max:100',
            'konsep' => 'nullable|string|max:5000',
            'brief' => 'nullable|string|max:5000',
            'target_audiens' => 'nullable|string|max:255',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Draft,Aktif,Selesai',
            'biaya' => 'required|numeric|min:0',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'talent_ids' => 'nullable|array',
            'talent_ids.*' => 'string|exists:talents,id_talent',
            'peran' => 'nullable|array',
            'peran.*' => 'nullable|string|max:100',
        ]);

        $gambarFile = $request->file('gambar');
        $gambarPath = $gambarFile->store('campaigns', 'public');
        $gambarData = base64_encode(file_get_contents($gambarFile->getRealPath()));
        $gambarMime = $gambarFile->getMimeType();

        try {
            DB::transaction(function () use ($validated, $request, $gambarPath, $gambarData, $gambarMime) {

                $campaignData = collect($validated)
                    ->except(['talent_ids', 'peran', 'gambar'])
                    ->toArray();

                $campaignData['id_campaign'] = $this->generateCampaignId();
                $campaignData['gambar'] = $gambarPath;
                $campaignData['gambar_data'] = $gambarData;
                $campaignData['gambar_mime'] = $gambarMime;

                $campaign = Campaign::create($campaignData);

                $this->syncTalents($campaign, $request);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($gambarPath);
            throw $e;
        }

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Campaign berhasil ditambahkan.');
    }

    // Form edit
    public function edit($id)
    {
        $campaign = Campaign::with('talents')->findOrFail($id);
        $talents = Talent::orderBy('nama_talent')->get();

        return view('admin.campaigns.form', compact('campaign', 'talents'));
    }

    // Memperbarui campaign
    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $validated = $request->validate([
            'brand' => 'nullable|string|max:150',
            'nama_campaign' => 'nullable|string|max:150',
            'nama_produk' => 'required|string|max:255',
            'platform' => 'required|string|max:100',
            'durasi' => 'required|string|max:100',
            'konsep' => 'nullable|string|max:5000',
            'brief' => 'nullable|string|max:5000',
            'target_audiens' => 'nullable|string|max:255',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Draft,Aktif,Selesai',
            'biaya' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'talent_ids' => 'nullable|array',
            'talent_ids.*' => 'string|exists:talents,id_talent',
            'peran' => 'nullable|array',
            'peran.*' => 'nullable|string|max:100',
        ]);

        $oldImage = $campaign->gambar;
        $newImage = null;
        $newImageData = null;
        $newImageMime = null;

        if ($request->hasFile('gambar')) {
            $newImageFile = $request->file('gambar');
            $newImage = $newImageFile->store('campaigns', 'public');
            $newImageData = base64_encode(file_get_contents($newImageFile->getRealPath()));
            $newImageMime = $newImageFile->getMimeType();
        }

        try {
            DB::transaction(function () use ($campaign, $validated, $request, $newImage, $newImageData, $newImageMime) {

                $campaignData = collect($validated)
                    ->except(['talent_ids', 'peran', 'gambar'])
                    ->toArray();

                if ($newImage) {
                    $campaignData['gambar'] = $newImage;
                    $campaignData['gambar_data'] = $newImageData;
                    $campaignData['gambar_mime'] = $newImageMime;
                }

                $campaign->update($campaignData);

                $this->syncTalents($campaign, $request);
            });
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Campaign berhasil diperbarui.');
    }

    // Menyimpan relasi talent
    private function syncTalents(Campaign $campaign, Request $request): void
    {
        $talentIds = $request->input('talent_ids', []);
        $roles = $request->input('peran', []);

        $syncData = [];

        foreach ($talentIds as $talentId) {
            $syncData[$talentId] = [
                'peran' => $roles[$talentId] ?? null,
            ];
        }

        $campaign->talents()->sync($syncData);
    }

    // Menghapus campaign
    public function destroy($id)
    {
        $campaign = Campaign::findOrFail($id);

        if ($campaign->gambar) {
            Storage::disk('public')->delete($campaign->gambar);
        }

        $campaign->delete();

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Campaign berhasil dihapus.');
    }

    // Preview seluruh campaign
    // Export seluruh campaign
    public function exportPdf()
    {
        $campaigns = Campaign::with('talents')
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'admin.campaigns.pdf',
            compact('campaigns')
        )->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-campaign.pdf');
    }

    // Export satu campaign
    public function singlePdf($id)
    {
        $campaign = Campaign::with('talents')
            ->findOrFail($id);

        $pdf = Pdf::loadView(
            'admin.campaigns.single-pdf',
            compact('campaign')
        )->setPaper('a4', 'portrait');

        return $pdf->stream(
            'campaign-'.$campaign->id_campaign.'.pdf'
        );
    }
}
