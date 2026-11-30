<?php

namespace App\Http\Controllers;

use App\Models\KategoriBerita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class KategoriBeritaController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hasil = KategoriBerita::orderBy('nama')->paginate(10);
        return response()->json($hasil);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $pesan  = "Record berhasil diinsert";
        $status = 201; // created
        $data   = null;
        $error  = "";

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:50|unique:kategori_berita,nama',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "pesan" => $validator->errors(),
                "error" => $error,
                "data"  => $data,
            ], 422);
        }

        try {
            $kategori = KategoriBerita::create($request->all());
            $data     = $kategori;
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
    public function show(string $id)
    {
        $hasil = KategoriBerita::find($id);
        if (!$hasil) {
            return response()->json(['message' => 'Record tidak ditemukan'], 404);
        }
        return response()->json($hasil);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $pesan  = "";
        $status = 200;
        $data   = null;
        $error  = "";

        $validator = Validator::make($request->all(), [
            'id'   => 'required|integer|exists:kategori_berita,id',
            'nama' => 'sometimes|string|max:50|unique:kategori_berita,nama,' . $request->id,
        ]);

        if ($validator->fails()) {
            return response()->json([
                "pesan" => $validator->errors(),
                "error" => $error,
                "data"  => $data,
            ], 422);
        }

        try {
            $kategori = KategoriBerita::find($request->id);
            if (!$kategori) {
                return response()->json([
                    "pesan" => "Record yg dimaksud tidak ditemukan",
                    "error" => $error,
                    "data"  => $data,
                ], 404);
            }

            $kategori->update($request->except('id'));

            $pesan = "Record berhasil diperbarui";
            $data  = $kategori;
        } catch (Exception $e) {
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
    public function destroy($id)
    {
        $pesan  = "";
        $status = 200;
        $data   = null;
        $error  = "";

        try {
            $kategori = KategoriBerita::find($id);

            if (!$kategori) {
                return response()->json([
                    "pesan" => "Kategori tidak ditemukan",
                    "error" => $error,
                    "data"  => $data,
                ], 404);
            }

            $kategori->delete();

            $pesan = "Record berhasil dihapus";
            $data  = ["id" => $id]; // atau return $kategori kalau mau full data
        } catch (Exception $e) {
            $pesan  = "Terjadi kesalahan pada server";
            $error  = $e->getMessage();
            $status = 500;
        }

        return response()->json([
            "pesan" => $pesan,
            "error" => $error,
            "data"  => $data,
        ], $status);
    }
}
