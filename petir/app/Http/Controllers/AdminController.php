<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Notification;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * DASHBOARD ADMIN
     */
  public function index()
{
    $reports = Report::with([
        'user',
        'category'
    ])
    ->latest()
    ->get();

    return view('admin.dashboard', compact('reports'));
}

public function show($id)
{
    $report = Report::with([
        'user',
        'category'
    ])->findOrFail($id);

    return view('admin.show', compact('report'));
}
    /**
     * UPDATE STATUS LAPORAN (FIX FINAL)
     */
    public function updateStatus(Request $request, $id)
    {
        // VALIDASI STATUS HARUS SAMA DENGAN USER
        $request->validate([
            'status' => 'required|in:process,completed,rejected'
        ]);

        $report = Report::with('user')->findOrFail($id);

        $oldStatus = $report->status;

        $report->update([
            'status' => $request->status
        ]);
$statusText = match($request->status) {
    'process' => 'sedang diproses',
    'completed' => 'telah selesai',
    'rejected' => 'ditolak',
    default => $request->status,
};

Notification::create([
    'user_id' => $report->user_id,
    'report_id' => $report->id,
    'title' => 'Status Laporan Diperbarui',
    'message' => 'Laporan "' . $report->title . '" ' . $statusText . ' oleh admin.',
]);
        // NOTIFIKASI KE USER
        Notification::create([
            'user_id' => $report->user_id,
            'title'   => 'Status Laporan Diperbarui',
            'message' => "Laporan #{$report->id} berubah dari {$oldStatus} menjadi {$request->status}",
            'is_read' => false,
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Status berhasil diperbarui!');
    }

    /**
     * HAPUS LAPORAN
     */
    public function destroy($id)
    {
        $report = Report::findOrFail($id);

        if ($report->image && Storage::disk('public')->exists($report->image)) {
            Storage::disk('public')->delete($report->image);
        }

        $report->delete();

        return back()->with('success', 'Laporan berhasil dihapus!');
    }

    /**
     * DOWNLOAD PDF
     */
    public function download()
    {
        $reports = Report::with(['user', 'category'])
            ->latest()
            ->get();

        $pdf = Pdf::loadView('admin.pdf_rekap', compact('reports'));

        return $pdf->download('rekap-laporan.pdf');
    }
}