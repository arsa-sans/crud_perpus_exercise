<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\Buku;
use Illuminate\Support\Facades\DB;
use Exception;
use PDOException;
use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;

class BukuController extends Controller
{
    // tampilan
    public function index(){
        $data = Buku::all();
        return view('buku.index', compact('data')); 
    }

    public function tampilForm(){
        $data = Buku::all();
        return view('buku.form'); 
    }

    // tambah
    public function store(StoreBukuRequest $request)
    {
        DB::beginTransaction();
        try {
            Buku::create($request->validated());
            DB::commit();
            return redirect('buku')->with('success', 'Data buku berhasil ditambahkan.');
        } catch (Exception | PDOException $e) {
            DB::rollBack();
            return redirect('buku')->with('error', $e->getMessage());
        }
    }


    // sambungan halaman edit
    public function edit($kode_buku)
    {
        $data = Buku::findOrFail($kode_buku);
        return view('buku.edit', compact('data'));
    }

    // edit
    public function update(UpdateBukuRequest $request, $kode_buku)
    {
        DB::beginTransaction();
        try {
            $buku = Buku::findOrFail($kode_buku);
            $buku->update($request->validated());
            DB::commit();
            return redirect('buku')->with('success', 'Data buku berhasil diperbarui.');
        } catch (Exception | PDOException $e) {
            DB::rollBack();
            return redirect('buku')->with('error', $e->getMessage());
        }
    }



    // hapus
    public function destroy($kode_buku)
    {

        DB::beginTransaction();
        try {
            $buku = Buku::findOrFail($kode_buku);
            $buku->delete();
            DB::commit();
            return redirect('buku')->with('success', 'Data buku berhasil dihapus.');
        } catch (Exception | PDOException $e) {
            DB::rollBack();
            return redirect('buku')->with('error', $e->getMessage());
        }

        return redirect('buku');
    }
}
