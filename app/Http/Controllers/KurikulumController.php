<?php
namespace App\Http\Controllers;
use App\Models\MasterKurikulum;
use App\Models\MasterProdi;
use Illuminate\Http\Request;

class KurikulumController extends Controller {
    public function index() {
        $kurikulums = MasterKurikulum::all();
        $prodis = MasterProdi::all();
        return view('kurikulum.index', compact('kurikulums', 'prodis'));
    }
    public function store(Request $request) {
        $request->validate([
            'id_kurikulum' => 'required|unique:master_kurikulums,id_kurikulum|max:10',
            'nama_kurikulum' => 'required|max:50',
            'id_prodi' => 'required|exists:master_prodis,id_prodi'
        ]);
        MasterKurikulum::create($request->all());
        return redirect()->back()->with('success', 'Kurikulum baru berhasil ditambah!');
    }
    public function destroy($id) {
        MasterKurikulum::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Kurikulum berhasil dihapus!');
    }
}