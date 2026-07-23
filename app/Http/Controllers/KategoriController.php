<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return view('kategori.index.index');
    }

    public function search(Request $request)
    {
        $nama = $request->nama;
        $kode = $request->kode;

        $data_search = Kategori::query();

        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%'.$nama.'%');
        if (!empty($kode)) $data_search = $data_search->where('kode', 'LIKE', '%'.$kode.'%');

        $data_search = $data_search->orderBy('id')->get();

        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        $item = $method == 'new' ? [] : Kategori::find($id);
        $data['item'] = $item;
        $data['method'] = $method;
        return view('kategori.form.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method == 'new') {
            $kategori = new Kategori;
        } else {
            $kategori = Kategori::find($id);
        }

        $kategori->nama = $request->nama;
        $kategori->kode = $request->kode;
        $kategori->save();

        return redirect('kategori');
    }

    public function singleView($id)
    {
        // eager loading sesuai catatan soal
        $data['data'] = Kategori::with('masterItems')->find($id);
        return view('kategori.single.index', $data);
    }

    public function delete($id)
    {
        Kategori::find($id)->delete();
        return redirect('kategori');
    }
}