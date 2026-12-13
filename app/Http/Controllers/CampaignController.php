<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Talent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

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

    // Menyimpan campaign
    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand' => 'nullable|string|max:150',
            'nama_campaign' => 'nullable|string|max:150',
            'nama_produk' => 'required|string|max:255',
            'platform' => 'required|string|max:100',
            'durasi' => 'required|string|max:100',
            'talent' => 'nullable|string|max:255',
            'konsep' => 'nullable|string|max:5000',
            'brief' => 'nullable|string|max:5000',
            'target_audiens' => 'nullable|string|max:255',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Draft,Aktif,Selesai',
            'biaya' => 'required|numeric|min:0',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'talent_ids' => 'nullable|array',
            'talent_ids.*' => 'integer|exists:talents,id_talent',
            'peran' => 'nullable|array',
            'peran.*' => 'nullable|string|max:100',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.string' => 'Nama produk harus berupa teks.',
            'nama_produk.max' => 'Nama produk maksimal 255 karakter.',
            'platform.required' => 'Platform wajib dipilih.',
            'platform.string' => 'Platform tidak valid.',
            'durasi.required' => 'Durasi campaign wajib diisi.',
            'biaya.required' => 'Biaya campaign wajib diisi.',
            'biaya.numeric' => 'Biaya campaign harus berupa angka.',
            'biaya.min' => 'Biaya campaign tidak boleh kurang dari 0.',
            'gambar.required' => 'Gambar produk wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $validated['gambar'] = $request->file('gambar')
            ->store('campaigns', 'public');

        $campaign = Campaign::create($validated);
        $this->syncTalents($campaign, $request);

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Campaign berhasil ditambahkan.');
    }

    // Form edit
    public function edit($id)
    {
        $campaign = Campaign::findOrFail($id);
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
            'talent' => 'nullable|string|max:255',
            'konsep' => 'nullable|string|max:5000',
            'brief' => 'nullable|string|max:5000',
            'target_audiens' => 'nullable|string|max:255',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Draft,Aktif,Selesai',
            'biaya' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'talent_ids' => 'nullable|array',
            'talent_ids.*' => 'integer|exists:talents,id_talent',
            'peran' => 'nullable|array',
            'peran.*' => 'nullable|string|max:100',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.string' => 'Nama produk harus berupa teks.',
            'nama_produk.max' => 'Nama produk maksimal 255 karakter.',
            'platform.required' => 'Platform wajib dipilih.',
            'platform.string' => 'Platform tidak valid.',
            'durasi.required' => 'Durasi campaign wajib diisi.',
            'biaya.required' => 'Biaya campaign wajib diisi.',
            'biaya.numeric' => 'Biaya campaign harus berupa angka.',
            'biaya.min' => 'Biaya campaign tidak boleh kurang dari 0.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Mengganti gambar jika ada gambar baru
        if ($request->hasFile('gambar')) {

            if ($campaign->gambar) {
                Storage::disk('public')->delete($campaign->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('campaigns', 'public');
        } else {
            unset($validated['gambar']);
        }

        $campaign->update($validated);
        $this->syncTalents($campaign, $request);

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Campaign berhasil diperbarui.');
    }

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
    public function exportPdf()
    {
        $campaigns = Campaign::latest()->get();

        $pdf = Pdf::loadView(
            'admin.campaigns.pdf',
            compact('campaigns')
        );

        return $pdf->stream('laporan-campaign.pdf');
    }

    // Preview satu campaign
    public function singlePdf($id)
    {
        $campaign = Campaign::findOrFail($id);

        $pdf = Pdf::loadView(
            'admin.campaigns.single-pdf',
            compact('campaign')
        );

        return $pdf->stream(
            'campaign-' . $campaign->id_campaign . '.pdf'
        );
    }
}
