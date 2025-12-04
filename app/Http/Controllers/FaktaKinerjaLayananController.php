<?php

namespace App\Http\Controllers;

use App\Models\FaktaKinerjaLayanan;
use Illuminate\Http\Request;

class FaktaKinerjaLayananController extends Controller
{
    public function index()
    {
        // Load relasi desa dan periode
        return response()->json(FaktaKinerjaLayanan::with(['desa', 'periode'])->get());
    }

    public function show($id)
    {
        return response()->json(FaktaKinerjaLayanan::with(['desa', 'periode'])->findOrFail($id));
    }

    public function store(Request $request)
    {
        $request->validate([
            'desa_id' => 'required|exists:desa,id',
            'periode_id' => 'required|exists:periode,id',
            'pers_ibu_hamil_kek_gizi' => 'nullable|numeric',
            'pers_ibu_hamil_ttd' => 'nullable|numeric',
            'pers_ibu_hamil_makanan_beragam' => 'nullable|numeric',
            'pers_ibu_hamil_anc6' => 'nullable|numeric',
            'pers_pelayanan_kb_pascapersalinan' => 'nullable|numeric',
            'pers_inisiasi_menyusui_dini' => 'nullable|numeric',
            'pers_asi_0_5_bln' => 'nullable|numeric',
            'pers_mp_asi_6_23_bln' => 'nullable|numeric',
            'pers_asi_6_23_bln' => 'nullable|numeric',
            'pers_baduta_gizi_buruk' => 'nullable|numeric',
            'pers_baduta_dipantau' => 'nullable|numeric',
            'pers_baduta_gizi_kurang' => 'nullable|numeric',
            'pers_imunisasi_rutin' => 'nullable|numeric',
            'pers_oralit_zinc_6_23_bln' => 'nullable|numeric',
            'pers_popm_cacingan_6_23_bln' => 'nullable|numeric',
            'pers_balita_gizi_buruk' => 'nullable|numeric',
            'pers_balita_dipantau' => 'nullable|numeric',
            'pers_balita_gizi_kurang' => 'nullable|numeric',
            'pers_oralit_zinc_24_59_bln' => 'nullable|numeric',
            'pers_pneumonia_balita' => 'nullable|numeric',
            'pers_popm_cacingan_balita' => 'nullable|numeric',
            'pers_remaja_putri_ttd' => 'nullable|numeric',
            'pers_remaja_putri_anemia' => 'nullable|numeric',
            'cakupan_calon_pengantin_periksa' => 'nullable|numeric',
            'pers_bimbingan_perkawinan' => 'nullable|numeric',
            'pers_air_minum_aman' => 'nullable|numeric',
            'pers_sanitasi_aman' => 'nullable|numeric',
            'kepemilikan_jkn' => 'nullable|numeric',
            'pers_pendampingan_tpk' => 'nullable|numeric',
            'pers_akta_kia' => 'nullable|numeric',
            'pers_program_pekarangan' => 'nullable|numeric',
        ]);

        $data = FaktaKinerjaLayanan::create($request->all());
        return response()->json($data, 201);
    }

    public function update(Request $request, $id)
    {
        $data = FaktaKinerjaLayanan::findOrFail($id);
        $data->update($request->all());
        return response()->json($data);
    }

    public function destroy($id)
    {
        FaktaKinerjaLayanan::destroy($id);
        return response()->json(['message' => 'Data Fakta Kinerja Layanan berhasil dihapus']);
    }
}
