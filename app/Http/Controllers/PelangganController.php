<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function create(Request $request)
    {
        return Pelanggan::create($request->all());
    }

    public function read()
    {
        return Pelanggan::all();
    }

    public function update(Request $request)
    {
        $pelanggan = Pelanggan::find($request->id);
        $pelanggan->update($request->all());
        return $pelanggan;
    }

    public function delete(Request $request)
    {
        Pelanggan::destroy($request->id);
        return response()->json(['message' => 'Deleted']);
    }
}
