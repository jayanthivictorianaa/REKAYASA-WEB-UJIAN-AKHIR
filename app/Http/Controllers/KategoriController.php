<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function create(Request $request)
{
    $request->validate([
        'nama' => 'required|string'
    ]);

    $kategori = Kategori::create([
        'nama' => $request->nama
    ]);

    return response()->json($kategori, 201);
}


    public function read()
    {
        return Kategori::all();
    }

    public function update(Request $request)
    {
        $kategori = Kategori::find($request->id);
        $kategori->update($request->all());
        return $kategori;
    }

    public function delete(Request $request)
    {
        Kategori::destroy($request->id);
        return response()->json(['message' => 'Deleted']);
    }
}
