<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BeritaController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
        $limit = $request->query('limit', 10); // default 10
        $hasil = Berita::with(['kategoriBerita'])
            ->orderBy('tanggal', 'desc')
            ->limit($limit)
            ->get();

        return response()->json($hasil);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $pesan  = "Record berhasil diinsert";
        $status = 201; // created
        $data   = null;
        $error  = "";

        $validator = Validator::make($request->all(), [
            'tanggal'   => 'required|date',
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori'  => 'required|exists:kategori_berita,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "pesan" => $validator->errors(),
                "error" => $error,
                "data"  => $data,
            ], 422);
        }

        try {
            $berita = Berita::create($request->only(['tanggal', 'judul', 'deskripsi', 'kategori']));
            $data   = $berita->load('kategoriBerita'); // sekaligus ambil relasi
        } catch (Exception $e) {
            $pesan  = "Terjadi kesalahan pada server";
            $error  = $e->getMessage(); // matikan di production kalau sensitif
            $status = 500;
        }

        return response()->json([
            "pesan" => $pesan,
            "error" => $error,
            "data"  => $data,
        ], $status);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {
        $hasil = Berita::with(['kategoriBerita'])->find($id);
        if (!$hasil) {
            return response()->json(['message' => 'Record tidak ditemukan'], 404);
        }
        return response()->json($hasil);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request) {
        $pesan  = "Record berhasil diperbarui";;
        $status = 200;
        $data   = null;
        $error  = "";

        $validator = Validator::make($request->all(), [
            'id'        => 'required|integer|exists:berita,id',
            'tanggal'   => 'sometimes|date',
            'judul'     => 'sometimes|string|max:255',
            'deskripsi' => 'sometimes|string',
            'kategori'  => 'sometimes|exists:kategori_berita,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "pesan" => $validator->errors(),
                "error" => $error,
                "data"  => $data,
            ], 422);
        }

        try {
            $berita = Berita::find($request->id);
            if (!$berita) {
                return response()->json([
                    "pesan" => "Record yg dimaksud tidak ditemukan",
                    "error" => $error,
                    "data"  => $data,
                ], 404);
            }

            // update semua field kecuali id
            $berita->fill($request->only(['tanggal', 'judul', 'deskripsi', 'kategori']));
            $berita->save();
            $data  = $berita->load('kategoriBerita'); // load relasi biar rapi
        }
        catch (Exception $e) {
            $pesan  = "Terjadi kesalahan pada server";
            $error  = $e->getMessage(); // matikan/di-comment kalau sensitif
            $status = 500;
        }

        return response()->json([
            "pesan" => $pesan,
            "error" => $error,
            "data"  => $data,
        ], $status);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        $pesan  = "";
        $status = 200;
        $data   = null;
        $error  = "";

        try {
            $berita = Berita::find($id);

            if (!$berita) {
                return response()->json([
                    "pesan" => "Berita tidak ditemukan",
                    "error" => $error,
                    "data"  => $data,
                ], 404);
            }

            $berita->delete();

            $pesan = "Record berhasil dihapus";
            $data  = ["id" => $id]; // opsional: bisa juga return data berita yang dihapus

        } catch (Exception $e) {
            $pesan  = "Terjadi kesalahan pada server";
            $error  = $e->getMessage(); // matikan di production kalau sensitif
            $status = 500;
        }

        return response()->json([
            "pesan" => $pesan,
            "error" => $error,
            "data"  => $data,
        ], $status);
    }
}
