<?php

namespace App\Http\Controllers;

use App\Models\Puskesmas;
use Illuminate\Http\Request;

class PuskesmasController extends Controller
{
    public function index()
    {
        return response()->json(Puskesmas::with('kecamatan')->get());
    }

    public function show($id)
    {
        return response()->json(Puskesmas::with('kecamatan')->findOrFail($id));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kecamatan_id' => 'required|exists:kecamatan,id',
            'nama_puskesmas' => 'required|string|max:150'
        ]);

        $puskesmas = Puskesmas::create($request->all());
        return response()->json($puskesmas, 201);
    }

    public function update(Request $request, $id)
    {
        $puskesmas = Puskesmas::findOrFail($id);
        $puskesmas->update($request->all());
        return response()->json($puskesmas);
    }

    public function destroy($id)
    {
        Puskesmas::destroy($id);
        return response()->json(['message' => 'Puskesmas berhasil dihapus']);
    }
}
