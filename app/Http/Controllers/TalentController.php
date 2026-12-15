<?php

namespace App\Http\Controllers;

use App\Models\Talent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TalentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $talents = Talent::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('id_talent', 'like', "%{$search}%")
                        ->orWhere('nama_talent', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('kontak', 'like', "%{$search}%");
                });
            })
            ->orderBy('id_talent', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.talents.index', compact('talents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.talents.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_talent' => 'required|string|max:150',
            'kategori' => 'required|string|max:100',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'kontak' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string|max:5000',
        ]);

        $validated['foto'] = $request->file('foto')->store('talents', 'public');
        $talentFile = $request->file('foto');
        $validated['foto_data'] = base64_encode(file_get_contents($talentFile->getRealPath()));
        $validated['foto_mime'] = $talentFile->getMimeType();
        $validated['id_talent'] = $this->generateTalentId();

        Talent::create($validated);

        return redirect()->route('admin.talents.index')
            ->with('success', 'Talent berhasil ditambahkan.');
    }

    private function generateTalentId(): string
    {
        $lastTalent = Talent::where('id_talent', 'like', 'TLN-%')
            ->orderByRaw('CAST(SUBSTRING(id_talent, 5) AS UNSIGNED) DESC')
            ->first();

        $number = $lastTalent
            ? ((int) substr($lastTalent->id_talent, 4)) + 1
            : 1;

        return 'TLN-'.str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $talent = Talent::findOrFail($id);

        return view('admin.talents.form', compact('talent'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $talent = Talent::findOrFail($id);

        return view('admin.talents.form', compact('talent'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $talent = Talent::findOrFail($id);

        $validated = $request->validate([
            'nama_talent' => 'required|string|max:150',
            'kategori' => 'required|string|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'kontak' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string|max:5000',
        ]);

        if ($request->hasFile('foto')) {
            $talentFile = $request->file('foto');
            if ($talent->foto) {
                Storage::disk('public')->delete($talent->foto);
            }

            $validated['foto'] = $talentFile->store('talents', 'public');
            $validated['foto_data'] = base64_encode(file_get_contents($talentFile->getRealPath()));
            $validated['foto_mime'] = $talentFile->getMimeType();
        } else {
            unset($validated['foto']);
        }

        $talent->update($validated);

        return redirect()->route('admin.talents.index')
            ->with('success', 'Talent berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $talent = Talent::findOrFail($id);

        if ($talent->foto) {
            Storage::disk('public')->delete($talent->foto);
        }

        $talent->delete();

        return redirect()->route('admin.talents.index')
            ->with('success', 'Talent berhasil dihapus.');
    }
}
