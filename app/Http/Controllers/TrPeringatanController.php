<?php

namespace App\Http\Controllers;

use App\Models\TrPeringatan;
use Illuminate\Http\Request;

class TrPeringatanController extends Controller {
    /**
     * Tampilkan semua peringatan (beserta jenis SP).
     */
    public function index() {
        return response()->json(
            TrPeringatan::with('jenisSp')->get()
        );
    }

    /**
     * Simpan peringatan baru.
     */
    public function store(Request $request) {
        $validated = $request->validate([
            'kepada'       => 'required|string|max:20',
            'jenis'        => 'required|integer|exists:m_jenis_sp,id',
            'tanggal'      => 'required|date',
            'pelaksanaan1' => 'required|date',
            'pelaksanaan2' => 'required|date',
            'berlaku1'     => 'required|date',
            'berlaku2'     => 'required|date',
            'pemberi'      => 'nullable|string|max:20',
            'uraian'       => 'nullable|string',
            'tahu1'        => 'nullable|string|max:20',
            'tahu2'        => 'nullable|string|max:20',
            'tahu3'        => 'nullable|string|max:20',
            'keterangan'   => 'nullable|string',
        ]);

        $peringatan = TrPeringatan::create($validated);

        return response()->json($peringatan, 201);
    }

    /**
     * Tampilkan detail peringatan.
     */
    public function show($nomer) {
        $peringatan = TrPeringatan::with('jenisSp')
            ->with('kepadaEmp')
            ->with('pemberiEmp')
            ->findOrFail($nomer);
        return response()->json($peringatan);
    }

    /**
     * Update peringatan.
     */
    public function update(Request $request) {
        $validated = $request->validate([
            'nomer'        => 'required|string|exists:tr_peringatan,nomer',
            'kepada'       => 'sometimes|required|string|max:20',
            'jenis'        => 'sometimes|required|integer|exists:m_jenis_sp,id',
            'tanggal'      => 'sometimes|required|date',
            'pelaksanaan1' => 'sometimes|required|date',
            'pelaksanaan2' => 'sometimes|required|date',
            'berlaku1'     => 'sometimes|required|date',
            'berlaku2'     => 'sometimes|required|date',
            'pemberi'      => 'nullable|string|max:20',
            'uraian'       => 'nullable|string',
            'tahu1'        => 'nullable|string|max:20',
            'tahu2'        => 'nullable|string|max:20',
            'tahu3'        => 'nullable|string|max:20',
            'keterangan'   => 'nullable|string',
        ]);

        $peringatan = TrPeringatan::findOrFail($validated['nomer']);
        unset($validated['nomer']); // biar nggak ikut di-update

        $peringatan->update($validated);

        return response()->json($peringatan);
    }

    /**
     * Hapus peringatan.
     */
    public function destroy($nomer) {
        $peringatan = TrPeringatan::findOrFail($nomer);
        $peringatan->delete();

        return response()->json(['message' => 'Peringatan berhasil dihapus']);
    }

    public function history($kepada) {
        $peringatan = TrPeringatan::with('jenisSp')
            ->where('kepada', $kepada)
            ->orderBy('tanggal', 'desc')
            ->limit(10)
            ->get();

        return response()->json($peringatan);
    }
}
