<?php

namespace App\Http\Controllers;

use App\Models\Pelatih;

use Illuminate\Http\Request;

class PelatihController extends Controller
{
    public function index(Request $request) {
        $pelatih_edit = $request->id ? Pelatih::find($request->id) : null;
        $daftar_pelatih = Pelatih::all();
        return view('pelatih', compact('daftar_pelatih', 'pelatih_edit'));
    }

    public function update(Request $request) {
        $pelatih = Pelatih::find($request->id);
        $pelatih->update($request->all());
        return redirect('/');
    }

    public function store(Request $request) {
    Pelatih::create($request->all()); 
    
    return redirect('/'); 
    }

    public function destroy($id) {
    $pelatih = Pelatih::find($id);
    if ($pelatih) {
        $pelatih->delete();
    }

    return redirect('/'); 
}
}
