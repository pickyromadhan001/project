<?php

namespace App\Http\Controllers;

use App\Models\Kabupaten;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KabupatenController extends Controller
{
    // GET /api/kabupaten
    public function index()
    {
        return response()->json(Kabupaten::all());
    }

    // GET /api/kabupaten/{id}
    public function show($id)
    {
        return response()->json(Kabupaten::findOrFail($id));
    }

    // POST /api/kabupaten
    public function store(Request $request)
    {
        $request->validate([
            'nama_kabupaten' => 'required|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'geom' => 'nullable|string'  // WKT polygon
        ]);

        $geom = $request->geom ? DB::raw("ST_GeomFromText('".$request->geom."')") : null;

        $kabupaten = Kabupaten::create([
            'nama_kabupaten' => $request->nama_kabupaten,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'geom' => $geom
        ]);

        return response()->json($kabupaten, 201);
    }

    // PUT /api/kabupaten/{id}
    public function update(Request $request, $id)
    {
        $kabupaten = Kabupaten::findOrFail($id);

        $request->validate([
            'nama_kabupaten' => 'sometimes|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'geom' => 'nullable|string'
        ]);

        if ($request->has('nama_kabupaten')) {
            $kabupaten->nama_kabupaten = $request->nama_kabupaten;
        }
        if ($request->has('latitude')) {
            $kabupaten->latitude = $request->latitude;
        }
        if ($request->has('longitude')) {
            $kabupaten->longitude = $request->longitude;
        }
        if ($request->has('geom')) {
            $kabupaten->geom = $request->geom ? DB::raw("ST_GeomFromText('".$request->geom."')") : null;
        }

        $kabupaten->save();

        return response()->json($kabupaten);
    }

    // DELETE /api/kabupaten/{id}
    public function destroy($id)
    {
        Kabupaten::destroy($id);
        return response()->json(['message' => 'Kabupaten berhasil dihapus']);
    }
}
