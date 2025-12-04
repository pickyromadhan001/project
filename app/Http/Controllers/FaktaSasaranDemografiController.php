<?php

namespace App\Http\Controllers;

use App\Models\FaktaSasaranDemografi;
use Illuminate\Http\Request;

class FaktaSasaranDemografiController extends Controller
{
    public function index()
    {
        return response()->json(FaktaSasaranDemografi::with(['desa','periode'])->get());
    }

    public function show($id)
    {
        return response()->json(FaktaSasaranDemografi::with(['desa','periode'])->findOrFail($id));
    }

    public function store(Request $request)
    {
        $request->validate([
            'desa_id' => 'required|exists:desa,id',
            'periode_id' => 'required|exists:periode,id',
            'jumlah_penduduk' => 'nullable|integer',
            'jumlah_keluarga' => 'nullable|integer',
            'remaja_putri' => 'nullable|integer',
            'ibu_hamil' => 'nullable|integer',
            'ibu_nifas' => 'nullable|integer',
            'calon_pengantin' => 'nullable|integer',
            'ibu_hamil_kek' => 'nullable|integer',
            'anak_0_59_bln' => 'nullable|integer',
            'kasus_diare_balita' => 'nullable|integer',
            'gizi_buruk_0_23_bln' => 'nullable|integer',
            'gizi_kurang_0_23_bln' => 'nullable|integer',
            'gizi_buruk_24_59_bln' => 'nullable|integer',
            'gizi_kurang_24_59_bln' => 'nullable|integer',
        ]);

        $data = FaktaSasaranDemografi::create($request->all());
        return response()->json($data, 201);
    }

    public function update(Request $request, $id)
    {
        $data = FaktaSasaranDemografi::findOrFail($id);
        $data->update($request->all());
        return response()->json($data);
    }

    public function destroy($id)
    {
        FaktaSasaranDemografi::destroy($id);
        return response()->json(['message' => 'Data sasaran demografi berhasil dihapus']);
    }
}
