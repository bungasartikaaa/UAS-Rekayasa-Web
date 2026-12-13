<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Talent;

class TalentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $talents = Talent::latest()->paginate(10);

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

        Talent::create($validated);

        return redirect()->route('admin.talents.index')
            ->with('success', 'Talent berhasil ditambahkan.');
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
            if ($talent->foto) {
                Storage::disk('public')->delete($talent->foto);
            }

            $validated['foto'] = $request->file('foto')->store('talents', 'public');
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
