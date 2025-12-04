<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Desa;
use App\Models\FaktaKinerjaLayanan;
use App\Models\Periode;

class GisController extends Controller
{
    /**
     * ===============================
     * API GIS GEOJSON STUNTING
     * ===============================
     * URL:
     * GET /api/geojson?tahun=2023
     */
    public function geojson(Request $request)
    {
        $tahun = $request->query('tahun');

        // Validasi parameter tahun
        if (!$tahun) {
            return response()->json([
                'status' => false,
                'message' => 'Parameter tahun wajib diisi'
            ], 422);
        }

        // Cari periode
        $periode = Periode::where('tahun', $tahun)->first();

        if (!$periode) {
            return response()->json([
                'status' => false,
                'message' => 'Data periode tidak ditemukan'
            ], 404);
        }

        // Ambil data layanan + desa
        $data = FaktaKinerjaLayanan::with('desa')
            ->where('periode_id', $periode->id)
            ->get();

        // Buat GeoJSON
        $features = [];

        foreach ($data as $row) {
            if (!$row->desa) continue;

            // Skip jika koordinat kosong
            if (!$row->desa->latitude || !$row->desa->longitude) continue;

            $features[] = [
                "type" => "Feature",
                "geometry" => [
                    "type" => "Point",
                    "coordinates" => [
                        (float) $row->desa->longitude,
                        (float) $row->desa->latitude
                    ]
                ],
                "properties" => [
                    "desa_id" => $row->desa->id,
                    "nama_desa" => $row->desa->nama_desa,

                    "balita_stunting" => $row->jml_balita_stunting,
                    "air_minum_aman" => $row->pct_akses_air_minum_aman,
                    "sanitasi_aman" => $row->pct_akses_sanitasi_aman,
                    "jaminan_kesehatan" => $row->pct_jaminan_kesehatan,

                    "tahun" => $periode->tahun
                ]
            ];
        }

        return response()->json([
            "type" => "FeatureCollection",
            "features" => $features
        ]);
    }
}
