<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jenis;
use Illuminate\Http\Request;
use App\Exports\JenisExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class JenisController extends Controller
{
    public function index()
    {
        $jenis = Jenis::latest()->paginate(10); // Naikkan paginate agar lebih banyak data
        return view('admin.jenis.index', compact('jenis'));
    }

    public function create()
    {
        return view('admin.jenis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:jenis,name',
            'description' => 'nullable|string',
        ]);
        Jenis::create($request->all());
        return redirect()->route('jenis.index')->with('success', 'Jenis created successfully.');
    }

    public function edit(Jenis $jeni)
    {
        return view('admin.jenis.edit', compact('jeni'));
    }

    public function update(Request $request, Jenis $jeni)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:jenis,name,' . $jeni->jenis_id . ',jenis_id',
            'description' => 'nullable|string',
        ]);
        $jeni->update($request->all());
        return redirect()->route('jenis.index')->with('success', 'Jenis updated successfully.');
    }

    public function destroy(Jenis $jeni)
    {
        $jeni->delete(); // Ini akan otomatis melakukan soft delete
        return redirect()->route('jenis.index')->with('success', 'Jenis moved to trash successfully.');
    }

    // === FUNGSI-FUNGSI BARU DI BAWAH INI ===

    /**
     * Menampilkan data yang sudah di-soft delete.
     */
    public function trash()
    {
        $trashedJenis = Jenis::onlyTrashed()->paginate(10);
        return view('admin.jenis.trash', compact('trashedJenis'));
    }

    /**
     * Mengembalikan data dari trash.
     */
    public function restore($jeni_id)
    {
        $jenis = Jenis::onlyTrashed()->findOrFail($jeni_id);
        $jenis->restore();
        return redirect()->route('jenis.trash')->with('success', 'Jenis restored successfully.');
    }

    /**
     * Menghapus data secara permanen dari database.
     */
    public function forceDelete($jeni_id)
    {
        $jenis = Jenis::onlyTrashed()->findOrFail($jeni_id);
        $jenis->forceDelete();
        return redirect()->route('jenis.trash')->with('success', 'Jenis permanently deleted.');
    }

    /**
     * Mengekspor data ke file Excel.
     */
    public function export()
    {
        // Pastikan Anda sudah membuat file export ini
        return Excel::download(new JenisExport, 'jenis_pesawat.xlsx');
    }

    public function exportPdf()
    {
        $jenis = Jenis::all();
        $pdf = Pdf::loadView('pdf.jenis', compact('jenis'));
        return $pdf->download('laporan-jenis-pesawat.pdf');
    }
}
