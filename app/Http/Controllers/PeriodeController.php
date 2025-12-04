<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function index()
    {
        return response()->json(Periode::all());
    }

    public function show($id)
    {
        return response()->json(Periode::findOrFail($id));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|digits:4|integer'
        ]);

        $periode = Periode::create($request->all());
        return response()->json($periode, 201);
    }

    public function update(Request $request, $id)
    {
        $periode = Periode::findOrFail($id);
        $periode->update($request->all());
        return response()->json($periode);
    }

    public function destroy($id)
    {
        Periode::destroy($id);
        return response()->json(['message' => 'Periode berhasil dihapus']);
    }
}
