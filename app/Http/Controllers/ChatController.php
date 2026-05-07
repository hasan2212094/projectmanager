<?php

namespace App\Http\Controllers;

use App\Models\Persentasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat');
    }

// public function send(Request $request)
// {
//     $msg = strtolower($request->message);

//     $total = Persentasi::count();
//     $pending = Persentasi::where('status_pekerjaan', 0)->count();
//     $progress = Persentasi::where('status_pekerjaan', 1)->count();
//     $done = Persentasi::where('status_pekerjaan', 2)->count();

//     $late = Persentasi::whereNotNull('target_date')
//         ->whereNull('actualfinish_date')
//         ->whereDate('target_date', '<', now())
//         ->count();

//     $avg = round(Persentasi::avg('persentase'), 1);

//     // 🔥 LOGIC CHATBOT
//     if (str_contains($msg, 'total')) {
//         $reply = "Total project saat ini: $total";
//     }
//     elseif (str_contains($msg, 'pending')) {
//         $reply = "Project pending: $pending";
//     }
//     elseif (str_contains($msg, 'progress')) {
//         $reply = "Project sedang berjalan: $progress";
//     }
//     elseif (str_contains($msg, 'selesai') || str_contains($msg, 'done')) {
//         $reply = "Project selesai: $done";
//     }
//     elseif (str_contains($msg, 'terlambat')) {
//         $reply = "Project terlambat: $late";
//     }
//     elseif (str_contains($msg, 'rata') || str_contains($msg, 'average')) {
//         $reply = "Rata-rata progress: $avg%";
//     }
//     else {
//         $reply = "Saya bisa bantu info project seperti: total, pending, progress, selesai, terlambat.";
//     }

//     return response()->json([
//         'reply' => $reply
//     ]);
// }

public function send(Request $request)
{
    $msg = strtolower($request->message);

    $projects = Persentasi::all();

    $total = $projects->count();
    $pending = $projects->where('status_pekerjaan', 0)->count();
    $progress = $projects->where('status_pekerjaan', 1)->count();
    $done = $projects->where('status_pekerjaan', 2)->count();

    $lateProjects = Persentasi::whereDate('target_date', '<', now())
        ->whereNull('actualfinish_date')
        ->get();

    $late = $lateProjects->count();

    $avg = round($projects->avg('persentase'), 1);

    // =========================
    // 📊 KONDISI PROJECT
    // =========================
    if (str_contains($msg, 'kondisi') || str_contains($msg, 'summary')) {

        return response()->json([
            'reply' => "📊 Berikut kondisi project saat ini:\n\n
            • Total Project : $total\n
            • Pending       : $pending\n
            • Progress      : $progress\n
            • Selesai       : $done\n
            • Terlambat     : $late\n
            • Rata-rata     : $avg%\n\n
            Semoga informasi ini membantu Anda 🙏"
        ]);
    }

    // =========================
    // ✅ PROJECT SELESAI + TANGGAL
    // =========================
    if (str_contains($msg, 'selesai') || str_contains($msg, 'done')) {

        $doneProjects = Persentasi::where('status_pekerjaan', 2)->get();

        if ($doneProjects->isEmpty()) {
            return response()->json([
                'reply' => "Saat ini belum ada project yang selesai 🙏"
            ]);
        }

        $list = $doneProjects->map(function ($item) {
            return $item->project . " (Selesai: " . \Carbon\Carbon::parse($item->actualfinish_date)->format('d M Y') . ")";
        })->implode("\n- ");

        return response()->json([
            'reply' => "✅ Berikut project yang telah selesai:\n\n- $list\n\nSemoga membantu 👍"
        ]);
    }

    // =========================
    // ⚠️ PROJECT TERLAMBAT DETAIL
    // =========================
    if (str_contains($msg, 'terlambat')) {

        if ($late == 0) {
            return response()->json([
                'reply' => "🎉 Kabar baik! Tidak ada project yang terlambat saat ini."
            ]);
        }

        $list = $lateProjects->map(function ($item) {
            return $item->project . " (Target: " . \Carbon\Carbon::parse($item->target_date)->format('d M Y') . ")";
        })->implode("\n- ");

        return response()->json([
            'reply' => "⚠️ Berikut project yang mengalami keterlambatan:\n\n- $list\n\nMohon segera ditindaklanjuti 🙏"
        ]);
    }

    // =========================
    // 🧠 REKOMENDASI AI
    // =========================
    if (str_contains($msg, 'rekomendasi') || str_contains($msg, 'saran')) {

        $reply = "🧠 Berikut rekomendasi untuk kondisi saat ini:\n\n";

        if ($late > 0) {
            $reply .= "- Prioritaskan penyelesaian project yang terlambat\n";
        }

        if ($pending > 0) {
            $reply .= "- Segera mulai project yang masih pending\n";
        }

        if ($avg < 50) {
            $reply .= "- Tingkatkan percepatan progress pekerjaan\n";
        }

        if ($done > 0) {
            $reply .= "- Pertahankan performa project yang sudah selesai\n";
        }

        $reply .= "\nSemoga membantu dalam pengambilan keputusan 🙏";

        return response()->json(['reply' => $reply]);
    }

    // =========================
    // 🤖 DEFAULT
    // =========================
    return response()->json([
        'reply' => "Halo 👋 Saya siap membantu Anda.\n\nAnda bisa menanyakan:\n
• kondisi project\n
• project selesai\n
• project terlambat\n
• rekomendasi\n\nSilakan tanyakan apa yang Anda butuhkan 😊"
    ]);
}
}
