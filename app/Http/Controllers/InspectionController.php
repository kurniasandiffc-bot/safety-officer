<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Inspection;
use Illuminate\Http\Request;
use App\Exports\InspectionsExport;
use Maatwebsite\Excel\Facades\Excel;

class InspectionController extends Controller
{
    public function index(Request $request)
    {
        $query = Inspection::query();

        // SEARCH
        if ($request->search) {

            $query->where(function ($q) use ($request) {

                $q->where('nomor', 'like', '%' . $request->search . '%')
                  ->orWhere('lokasi', 'like', '%' . $request->search . '%')
                  ->orWhere('pic', 'like', '%' . $request->search . '%');

            });
        }

        // FILTER STATUS
        if ($request->status) {

            if ($request->status == 'Open') {

                $query->where('status', 'Open')
                    ->where(function ($q) {
                        $q->whereNull('due_date')
                          ->orWhereDate('due_date', '>=', now());
                    });

            } elseif ($request->status == 'Close') {

                $query->where('status', 'Close');

            } elseif ($request->status == 'Overdue') {

                $query->where('status', 'Open')
                    ->whereDate('due_date', '<', now());
            }
        }

        $inspections = $query->latest()->get();

        $totalInspection = Inspection::count();

        $totalOpen = Inspection::where('status', 'Open')->count();

        $totalClose = Inspection::where('status', 'Close')->count();

        $totalOverdue = Inspection::where('status', 'Open')
            ->whereDate('due_date', '<', now())
            ->count();

        $monthlyInspection = Inspection::selectRaw("
            strftime('%m', tanggal) as bulan,
            COUNT(*) as total
        ")
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get();

        return view('inspections.index', compact(
            'inspections',
            'totalInspection',
            'totalOpen',
            'totalClose',
            'totalOverdue',
            'monthlyInspection'
        ));
    }

    public function create()
    {
        return view('inspections.create');
    }

    public function store(Request $request)
    {
        $last = Inspection::latest()->first();

        if ($last && $last->nomor) {
            $number = intval(substr($last->nomor, -4)) + 1;
        } else {
            $number = 1;
        }

        $nomor = 'INS-' . date('Y') . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);

        $namaFoto = null;

        if ($request->hasFile('foto')) {

            $namaFoto = time() . '.' . $request->foto->extension();

            $request->foto->storeAs(
                'inspections',
                $namaFoto,
                'public'
            );
        }

        Inspection::create([
            'nomor' => $nomor,
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
            'kategori' => $request->kategori,
            'temuan' => $request->temuan,
            'foto' => $namaFoto,
            'status' => 'Open',
            'pic' => $request->pic,
            'due_date' => $request->due_date
        ]);

        return redirect()->route('inspections.index');
    }

    public function closeForm(Inspection $inspection)
    {
        return view('inspections.close', compact('inspection'));
    }

    public function closeStore(Request $request, Inspection $inspection)
    {
        $closePhoto = null;

        if ($request->hasFile('closeout_photo')) {

            $closePhoto = time() . '_close.' .
                $request->closeout_photo->extension();

            $request->closeout_photo->storeAs(
                'inspections',
                $closePhoto,
                'public'
            );
        }

        $inspection->update([
            'status' => 'Close',
            'corrective_action' => $request->corrective_action,
            'closeout_photo' => $closePhoto,
            'closed_date' => now()->format('Y-m-d')
        ]);

        return redirect()->route('inspections.index');
    }

    public function edit(Inspection $inspection)
    {
        return view('inspections.edit', compact('inspection'));
    }

    public function update(Request $request, Inspection $inspection)
    {
        $inspection->update([
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
            'kategori' => $request->kategori,
            'temuan' => $request->temuan,
            'pic' => $request->pic,
            'due_date' => $request->due_date,
        ]);

        return redirect()->route('inspections.index');
    }

    public function export()
    {
        return Excel::download(
            new InspectionsExport(),
            'Safety_Inspection.xlsx'
        );
    }

    public function pdf()
{
    $inspections = Inspection::latest()->get();

    $pdf = Pdf::loadView(
        'inspections.pdf',
        compact('inspections')
    );

    return $pdf->download('Safety_Inspection_Report.pdf');
}

    public function destroy(Inspection $inspection)
    {
        $inspection->delete();

        return redirect()
            ->route('inspections.index')
            ->with('success', 'Data inspeksi berhasil dihapus');
    }
}

