<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KecamatanController extends Controller
{
    public function index()
    {
        return response()->json(Kecamatan::with('kabupaten')->get());
    }

    public function show($id)
    {
        return response()->json(Kecamatan::with('kabupaten')->findOrFail($id));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kabupaten_id' => 'required|exists:kabupaten,id',
            'nama_kecamatan' => 'required|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'geom' => 'nullable|string'
        ]);

        $geom = $request->geom ? DB::raw("ST_GeomFromText('".$request->geom."')") : null;

        $kecamatan = Kecamatan::create([
            'kabupaten_id' => $request->kabupaten_id,
            'nama_kecamatan' => $request->nama_kecamatan,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'geom' => $geom
        ]);

        return response()->json($kecamatan, 201);
    }

    public function update(Request $request, $id)
    {
        $kecamatan = Kecamatan::findOrFail($id);

        $request->validate([
            'kabupaten_id' => 'sometimes|exists:kabupaten,id',
            'nama_kecamatan' => 'sometimes|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'geom' => 'nullable|string'
        ]);

        if ($request->has('kabupaten_id')) {
            $kecamatan->kabupaten_id = $request->kabupaten_id;
        }
        if ($request->has('nama_kecamatan')) {
            $kecamatan->nama_kecamatan = $request->nama_kecamatan;
        }
        if ($request->has('latitude')) {
            $kecamatan->latitude = $request->latitude;
        }
        if ($request->has('longitude')) {
            $kecamatan->longitude = $request->longitude;
        }
        if ($request->has('geom')) {
            $kecamatan->geom = $request->geom ? DB::raw("ST_GeomFromText('".$request->geom."')") : null;
        }

        $kecamatan->save();

        return response()->json($kecamatan);
    }

    public function destroy($id)
    {
        Kecamatan::destroy($id);
        return response()->json(['message' => 'Kecamatan berhasil dihapus']);
    }
}
