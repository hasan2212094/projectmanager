<?php

namespace App\Http\Controllers;

use App\Models\NamePT;
use App\Models\Persentasi;
use App\Models\Workorder;
use Illuminate\Http\Request;

class PersentasiController extends Controller
{
 public function index()
{
    $persentasis = Persentasi::with(['workorder','pt'])->paginate(10);

    return view('persentasi.index', compact('persentasis'));
}
 public function create()
 {
    $workorders = Workorder::all();
    $pts = NamePT::all();

    return view('persentasi.create', compact('workorders', 'pts')); 
 }

 public function store(Request $request)
{
    try {
        $request->validate([
            'workorder_id' => 'required|exists:workorders,id',
            'workarea' => 'required',
            'project' => 'required',
            'pt_id' => 'required|exists:name_p_t_s,id',
            'user_pm' => 'required',
            'qty' => 'required|integer',
            'target_date' => 'required|date',
        ]);

        Persentasi::create([
            'workorder_id' => $request->workorder_id,
            'workarea' => $request->workarea,
            'project' => $request->project,
            'pt_id' => $request->pt_id,
            'user_pm' => $request->user_pm,
            'qty' => $request->qty,
            'target_date' => $request->target_date,

            // default
            'status_pekerjaan' => 0,
            'status_proses' => 0,
            'persentase' => 0,

            'keterangan' => $request->keterangan ?? null,
        ]);

        return redirect()->route('presentasi.index')
            ->with('success', '✅ Data berhasil dibuat');

    } catch (\Exception $e) {
        return back()->withInput()->with('error', $e->getMessage());
    }
}
public function indexprogress($id)
{
    $data = Persentasi::with('images_progress')->findOrFail($id);
    return view('persentasi.updateprogress', compact('data'));
}

public function updateprogress(Request $request, $id)
{
    try {
        $data = Persentasi::findOrFail($id);

        $request->validate([
            'status_pekerjaan' => 'required|integer',
            'persentase' => 'required|integer|min:0|max:100',
            'keterangan' => 'nullable|string|max:1000',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data->status_pekerjaan = $request->status_pekerjaan;
        $data->persentase = $request->persentase;
        $data->keterangan = $request->keterangan;


        if ($request->status_pekerjaan == 2 && !$data->actualfinish_date) {
            $data->actualfinish_date = now();
        }

        // kalau mau reset saat tidak done (optional)
        if ($request->status_pekerjaan != 2) {
            $data->actualfinish_date = null;
        }

        $data->save();

        // upload gambar
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {

                $path = $image->store('persentasi', 'public');

                $data->images_progress()->create([
                    'image_path' => $path
                ]);
            }
        }

        return back()->with('success', '✅ Progress berhasil diupdate');

    } catch (\Exception $e) {
        return back()->with('error', '❌ ' . $e->getMessage());
    }
}
}
