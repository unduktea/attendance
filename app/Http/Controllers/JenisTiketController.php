<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use App\Models\JenisTiket;
use Illuminate\Support\Facades\DB;

class JenisTiketController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index() {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {
        $pesan = "Sukses menghapus data!";
        $sesuatu = JenisTiket::find($id);
        if ($sesuatu) {
            try {
                $sesuatu->delete();
            }
            catch(Exception $e){
                $pesan =  "Gagal menghapus data: ".$e->getMessage();
            }
        }
        else {
            $pesan = "Data tidak ditemukan!";
        }
        return $pesan;
    }

    public function umpanDropdown() {
        $dataset = JenisTiket::select("id", "jenis as nama")
            ->orderBy("jenis")
            ->get();
        return response()->json($dataset);
    }
}
