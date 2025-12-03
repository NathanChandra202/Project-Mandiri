<?php

namespace App\Http\Controllers;

use App\Models\Aircraft;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{

    public function store(Request $request)
    {
        // validasi input
        $request->validate([
            'aircraft_id' => 'required|exists:aircraft,aircraft_id',
            'message' => 'required|string|min:10',
            'cara_bayar_id' => 'required|exists:cara_bayars,cara_bayar_id',
        ]);

        // ambil data pesawat buat harga
        $aircraft = Aircraft::findOrFail($request->aircraft_id);

        // buat transaksi
        Transaction::create([
            'buyer_id' => Auth::id(), // ngambil id buyer
            'aircraft_id' => $request->aircraft_id,
            'message' => $request->message,
            'price' => $aircraft->price, // ambil harga pesawat
            'cara_bayar_id' => $request->cara_bayar_id,
            'status' => 'pending', //status default
        ]);

        // redirect balik ke halaman detail
        return redirect()->back()->with('success', 'Your inquiry has been sent successfully!');
    }
}
