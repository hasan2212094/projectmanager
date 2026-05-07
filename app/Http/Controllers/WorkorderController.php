<?php

namespace App\Http\Controllers;

use App\Models\NamePT;
use App\Models\Workorder;
use Illuminate\Http\Request;

class WorkorderController extends Controller
{
  public function index()
    {
        $workorders = Workorder::all();

        return view('workorder.index', compact('workorders'));
    }


    /**
     * Form tambah role
     */
    public function create()
    {
        $pts = NamePT::all();

        return view('workorder.create', compact('pts'));
    }


    /**
     * Simpan role baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomer' => 'required|string|max:100',
            'pt_id' => ['required','exists:name_p_t_s,id']
        ]);

        Workorder::create([
            'nomer' => $request->nomer,
            'pt_id'=> $request->pt_id
        ]);

        return redirect()->route('workorder.index')
            ->with('success', 'Nama Perusahaan berhasil ditambahkan');
    }


    /**
     * Form edit role
     */
    public function edit($id)
    {
        $workorder = Workorder::findOrFail($id);

        return view('workorder.edit', compact('workorder'));
    }


    /**
     * Update role
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nomer' => 'required|string|max:100',
            'pt_id' => ['required','exists:name_p_t_s,id']
        ]);

        $workorder = Workorder::findOrFail($id);

        $workorder->update([
            'nomer' => $request->name,
            'pt_id' => $request->pt_id
        ]);

        return redirect()->route('roles.index')
            ->with('success', 'Role berhasil diupdate');
    }


    /**
     * Hapus role
     */
    public function destroy($id)
    {
        $workorder = Workorder::findOrFail($id);

        $workorder->delete();

        return redirect()->route('workorder.index')
            ->with('success', 'Workorder berhasil dihapus');
    }
}
