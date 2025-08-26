<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $toko = [
            'nama_toko' => 'Toko Rels',
            'alamat' => 'Jl sukamaju no 123',
            'type' => 'Ruko'
        ];

        $search = $request->keyword;

        $produk = Produk::when($search, function ($query, $search) {
            return $query->where('nama_produk', 'like', "%{$search}%")
                         ->orWhere('deskripsi_produk', 'like', "%{$search}%");
        })->get();

        return view('pages.produk.show', [
            'data_toko' => $toko,
            'data_produk' => $produk
        ]);
    }

    public function create()
    {
        return view('pages.produk.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|min:8|max:30',
            'harga_produk' => 'required|numeric',
            'deskripsi' => 'required',
        ], [
            'nama_produk.required' => 'Nama produk harus diisi',
            'nama_produk.min' => 'Nama produk minimal 8 karakter',
            'nama_produk.max' => 'Nama produk maksimal 30 karakter',
            'harga_produk.required' => 'Harga produk harus diisi',
            'harga_produk.numeric' => 'Harga produk harus berupa angka',
            'deskripsi.required' => 'Deskripsi produk harus diisi',
        ]);

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga_produk,
            'deskripsi_produk' => $request->deskripsi,
        ]);

        return redirect('/product')->with('message', 'Data produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data_produk = Produk::findOrFail($id);
        return view('pages.produk.edit', compact('data_produk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|min:8|max:30',
            'harga_produk' => 'required|numeric',
            'deskripsi' => 'required',
        ], [
            'nama_produk.required' => 'Nama produk harus diisi',
            'nama_produk.min' => 'Nama produk minimal 8 karakter',
            'nama_produk.max' => 'Nama produk maksimal 30 karakter',
            'harga_produk.required' => 'Harga produk harus diisi',
            'harga_produk.numeric' => 'Harga produk harus berupa angka',
            'deskripsi.required' => 'Deskripsi produk harus diisi',
        ]);

        Produk::where('id_produk', $id)->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga_produk,
            'deskripsi_produk' => $request->deskripsi,
        ]);

        return redirect('/product')->with('message', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Produk::findOrFail($id)->delete();
        return redirect('/product')->with('message', 'Data produk berhasil dihapus!');
    }
}
