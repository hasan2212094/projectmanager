<?php

namespace App\Http\Controllers;

use App\Models\Persentasi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Persentasi::count();

        $pending = Persentasi::where('status_pekerjaan', 0)->count();
        $progress = Persentasi::where('status_pekerjaan', 1)->count();
        $done = Persentasi::where('status_pekerjaan', 2)->count();

        $avgProgress = Persentasi::avg('persentase') ?? 0;

        // 🔥 tambahan untuk table
        $persentasis = Persentasi::latest()->get();

        return view('dashboard', compact(
            'total',
            'pending',
            'progress',
            'done',
            'avgProgress',
            'persentasis'
        ));
    }
}
