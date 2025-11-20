<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Category;
use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bukus = Buku::with('category')->get();
        return view('buku.index', compact('bukus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('buku.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBukuRequest $request)
    {
        $validatedData = $request->validated();

        if ($request->file('sampul')) {
            $validatedData['sampul'] = $request->file('sampul')->store('sampul-buku');
        }

        Buku::create($validatedData);

        return redirect('/buku')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $categories = Category::all();
        return view('buku.edit', compact('buku', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBukuRequest $request, $id)
    {
        $validatedData = $request->validated();

        $buku = Buku::findOrFail($id);

        if ($request->file('sampul')) {
            // Hapus sampul lama jika ada
            if ($buku->sampul) {
                Storage::delete($buku->sampul);
            }
            $validatedData['sampul'] = $request->file('sampul')->store('sampul-buku');
        }

        $buku->update($validatedData);

        return redirect('/buku')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        
        // Hapus file sampul jika ada
        if ($buku->sampul) {
            Storage::delete($buku->sampul);
        }
        
        $buku->delete();

        return redirect('/buku')->with('success', 'Buku berhasil dihapus!');
    }
}