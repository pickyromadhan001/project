<?php

namespace App\Http\Controllers;

use App\Models\Desa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DesaController extends Controller
{
    public function index()
    {
        return response()->json(Desa::with(['kecamatan', 'puskesmas'])->get());
    }

    public function show($id)
    {
        return response()->json(Desa::with(['kecamatan', 'puskesmas'])->findOrFail($id));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_desa_bps' => 'nullable|string|max:50',
            'id_desa_kemendagri' => 'nullable|string|max:50',
            'kecamatan_id' => 'required|exists:kecamatan,id',
            'puskesmas_id' => 'nullable|exists:puskesmas,id',
            'nama_desa' => 'required|string|max:150',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'geom' => 'nullable|string'
        ]);

        $geom = $request->geom ? DB::raw("ST_GeomFromText('".$request->geom."')") : null;

        $desa = Desa::create([
            'id_desa_bps' => $request->id_desa_bps,
            'id_desa_kemendagri' => $request->id_desa_kemendagri,
            'kecamatan_id' => $request->kecamatan_id,
            'puskesmas_id' => $request->puskesmas_id,
            'nama_desa' => $request->nama_desa,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'geom' => $geom
        ]);

        return response()->json($desa, 201);
    }

    public function update(Request $request, $id)
    {
        $desa = Desa::findOrFail($id);

        $request->validate([
            'id_desa_bps' => 'nullable|string|max:50',
            'id_desa_kemendagri' => 'nullable|string|max:50',
            'kecamatan_id' => 'sometimes|exists:kecamatan,id',
            'puskesmas_id' => 'nullable|exists:puskesmas,id',
            'nama_desa' => 'sometimes|string|max:150',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'geom' => 'nullable|string'
        ]);

        if ($request->has('id_desa_bps')) $desa->id_desa_bps = $request->id_desa_bps;
        if ($request->has('id_desa_kemendagri')) $desa->id_desa_kemendagri = $request->id_desa_kemendagri;
        if ($request->has('kecamatan_id')) $desa->kecamatan_id = $request->kecamatan_id;
        if ($request->has('puskesmas_id')) $desa->puskesmas_id = $request->puskesmas_id;
        if ($request->has('nama_desa')) $desa->nama_desa = $request->nama_desa;
        if ($request->has('latitude')) $desa->latitude = $request->latitude;
        if ($request->has('longitude')) $desa->longitude = $request->longitude;
        if ($request->has('geom')) {
            $desa->geom = $request->geom ? DB::raw("ST_GeomFromText('".$request->geom."')") : null;
        }

        $desa->save();

        return response()->json($desa);
    }

    public function destroy($id)
    {
        Desa::destroy($id);
        return response()->json(['message' => 'Desa berhasil dihapus']);
    }
}
