<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User; // Pastikan use ini ada
use App\Exports\UsersExport;
use Illuminate\Http\Request; // Pastikan use ini ada
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    public function index()
    {
        // Ini sudah benar, dengan trait SoftDeletes di model,
        // ini HANYA akan mengambil user yang TIDAK di-trash
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,seller,buyer',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // Sesuaikan route-nya jika perlu, misal 'admin.users.index'
        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,seller,buyer',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        // Sesuaikan route-nya jika perlu
        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        // Ini sudah benar. Jika model User pakai trait SoftDeletes,
        // perintah ini akan otomatis melakukan SOFT DELETE (memindahkan ke trash)
        $user->delete();

        // Sesuaikan route-nya jika perlu
        return redirect()->route('users.index')->with('success', 'User moved to trash successfully.');
    }

    public function export()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }

    // --- FUNGSI BARU UNTUK SOFT DELETES ---

    /**
     * Menampilkan halaman data user yang sudah di-trash.
     */
    public function trash()
    {
        // Ambil HANYA user yang sudah di-soft-delete
        $trashedUsers = User::onlyTrashed()->latest()->paginate(10);

        // Pastikan view 'admin.users.trash' ada
        return view('admin.users.trash', compact('trashedUsers'));
    }

    /**
     * Mengembalikan data user dari trash.
     */
    public function restore($id)
    {
        // Cari user di trash berdasarkan ID
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        // Sesuaikan route-nya jika perlu, misal 'admin.users.trash'
        return redirect()->route('users.trash')->with('success', 'User restored successfully.');
    }

    /**
     * Menghapus data user secara permanen dari database.
     */
    public function forceDelete($id)
    {
        // Cari user di trash berdasarkan ID
        $user = User::onlyTrashed()->findOrFail($id);
        $user->forceDelete(); // Hapus permanen

        // Sesuaikan route-nya jika perlu
        return redirect()->route('users.trash')->with('success', 'User deleted permanently.');
    }

    public function exportPdf()
{
    $users = User::all(); // Ambil semua data user
    $pdf = Pdf::loadView('pdf.users', compact('users')); // Load view khusus PDF
    return $pdf->download('users-report.pdf');
}
}
