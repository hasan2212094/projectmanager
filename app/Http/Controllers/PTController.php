<?php

namespace App\Http\Controllers;

use App\Models\NamePT;
use Illuminate\Http\Request;

class PTController extends Controller
{
   /**
     * Menampilkan semua role
     */
    public function index()
    {
        $pts = NamePT::all();

        return view('pt.index', compact('pts'));
    }


    /**
     * Form tambah role
     */
    public function create()
    {
        return view('pt.create');
    }


    /**
     * Simpan role baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100'
        ]);

        NamePT::create([
            'name' => $request->name
        ]);

        return redirect()->route('pt.index')
            ->with('success', 'Nama Perusahaan berhasil ditambahkan');
    }


    /**
     * Form edit role
     */
    public function edit($id)
    {
        $role = NamePT::findOrFail($id);

        return view('roles.edit', compact('role'));
    }


    /**
     * Update role
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100'
        ]);

        $role = NamePT::findOrFail($id);

        $role->update([
            'name' => $request->name
        ]);

        return redirect()->route('roles.index')
            ->with('success', 'Role berhasil diupdate');
    }


    /**
     * Hapus role
     */
    public function destroy($id)
    {
        $role = NamePT::findOrFail($id);

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Role berhasil dihapus');
    }
}
