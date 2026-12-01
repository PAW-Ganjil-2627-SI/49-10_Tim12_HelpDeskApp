<?php

namespace App\Http\Controllers;

use App\Models\Ekspedisi;
use Illuminate\Http\Request;

class EkspedisiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
        public function index()
    {
        $ekspedisi = Ekspedisi::latest()->get();
        return view('ekspedisi.index', compact('ekspedisi'));   
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ekspedisi.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'solusi' => 'required|string',
        ]);

        Ekspedisi::create($request->only(['judul', 'kategori', 'solusi']));

        return redirect()->route('ekspedisi.index')->with('success', 'Data ekspedisi berhasil ditambahkan!');
    }
     

    /**
     * Display the specified resource.
     */
    public function show(Ekspedisi $ekspedisi)
    {
        return view('ekspedisi.edit', compact('ekspedisi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ekspedisi $ekspedisi)
    {
        return view('ekspedisi.edit', compact('ekspedisi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ekspedisi $ekspedisi)
    {
       $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'solusi' => 'required|string',
        ]);

        $ekspedisi->update($request->only(['judul', 'kategori', 'solusi']));

        return redirect()->route('ekspedisi.index')->with('success', 'Data ekspedisi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ekspedisi $ekspedisi)
    {
       $ekspedisi->delete();
        return redirect()->route('ekspedisi.index')->with('success', 'Data ekspedisi berhasil dihapus!');
    }
}   
