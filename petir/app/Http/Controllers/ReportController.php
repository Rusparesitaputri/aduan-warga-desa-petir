<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Category;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Report::with(['user', 'category', 'comments'])->latest();

        if ($status == 'pending') {
            $query->where('status', 'pending');
        } elseif ($status == 'process') {
            $query->where('status', 'process');
        } elseif ($status == 'completed') {
            $query->whereIn('status', ['completed', 'done', 'finished', 'selesai']);
        } elseif ($status == 'rejected') {
            $query->whereIn('status', ['rejected', 'reject', 'ditolak']);
        }

        $allReports = $query->get();

        return view('dashboard', compact('allReports', 'status'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $categories = Category::all();
        return view('reports.create', compact('categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'address'     => 'nullable|string',
            'latitude'    => 'nullable',
            'longitude'   => 'nullable',
        ]);

        $path = $request->hasFile('image')
            ? $request->file('image')->store('reports', 'public')
            : null;

        $report = Report::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'image'       => $path,
            'address'     => $request->address,
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
            'status'      => 'pending',
        ]);

        Notification::create([
            'user_id'   => Auth::id(),
            'report_id' => $report->id,
            'title'     => 'Laporan Terkirim',
            'message'   => 'Laporan "' . $report->title . '" berhasil dikirim.',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Laporan berhasil dikirim');
    }

    /*
    |--------------------------------------------------------------------------
    | MY REPORTS
    |--------------------------------------------------------------------------
    */
    public function myReports(Request $request)
    {
        $status = $request->query('status', 'pending');

        $query = Report::where('user_id', Auth::id())
            ->with(['category', 'comments']);

        if ($status == 'pending') {
            $query->where('status', 'pending');
        } elseif ($status == 'process') {
            $query->where('status', 'process');
        } elseif ($status == 'completed') {
            $query->whereIn('status', ['completed', 'done', 'finished', 'selesai']);
        } elseif ($status == 'rejected') {
            $query->whereIn('status', ['rejected', 'reject', 'ditolak']);
        }

        $reports = $query->latest()->get();

        return view('reports.my-reports', compact('reports', 'status'));
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $report = Report::with(['user', 'category', 'comments'])->findOrFail($id);
        return view('reports.show', compact('report'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $report = Report::findOrFail($id);

        if ($report->user_id != auth()->id()) abort(403);

        if ($report->status != 'pending') {
            return redirect()->route('reports.me')
                ->with('error', 'Laporan tidak dapat diedit.');
        }

        $categories = Category::all();

        return view('reports.edit', compact('report', 'categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        if ($report->user_id != auth()->id()) abort(403);

        if ($report->status != 'pending') {
            return redirect()->route('reports.me')
                ->with('error', 'Laporan tidak dapat diperbarui.');
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'address'     => 'nullable|string',
            'latitude'    => 'nullable',
            'longitude'   => 'nullable',
        ]);

        if ($request->hasFile('image')) {
            if ($report->image) {
                Storage::disk('public')->delete($report->image);
            }

            $report->image = $request->file('image')->store('reports', 'public');
        }

        $report->update([
            'title'       => $request->title,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'address'     => $request->address,
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
        ]);

        return redirect()->route('reports.me')
            ->with('success', 'Laporan berhasil diperbarui');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $report = Report::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($report->status != 'pending') {
            return back()->with('error', 'Laporan tidak bisa dihapus.');
        }

        if ($report->image) {
            Storage::disk('public')->delete($report->image);
        }

        $report->delete();

        return back()->with('success', 'Laporan berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | PDF
    |--------------------------------------------------------------------------
    */
    public function downloadPdf($id)
    {
        $report = Report::with(['user', 'category'])->findOrFail($id);

        $pdf = Pdf::loadView('reports.pdf', compact('report'));

        return $pdf->download('laporan-' . $report->id . '.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS (FIXED + SAFE)
    |--------------------------------------------------------------------------
    */
    public function notifications()
    {
        $reports = Report::where('user_id', auth()->id())
            ->latest()
            ->get();

        $notifications = [];

        foreach ($reports as $report) {

            $notifications[] = (object)[
                'title' => match ($report->status) {
                    'pending' => 'Laporan Terkirim',
                    'process' => 'Diproses',
                    'rejected', 'reject', 'ditolak' => 'Ditolak',
                    default => 'Selesai'
                },

                'message' => match ($report->status) {
                    'pending' => 'Laporan Anda menunggu verifikasi admin.',
                    'process' => 'Laporan Anda sedang diproses.',
                    'rejected', 'reject', 'ditolak' => 'Laporan Anda ditolak admin.',
                    default => 'Laporan Anda telah selesai.'
                },

                'is_read' => false, // ✔ FIX ERROR KAMU
                'created_at' => $report->updated_at ?? $report->created_at,
            ];
        }

        if (session('status')) {
            $notifications[] = (object)[
                'title' => 'Info',
                'message' => session('status'),
                'is_read' => false,
                'created_at' => now(),
            ];
        }

        return view('notifications.index', compact('notifications'));
    }
}