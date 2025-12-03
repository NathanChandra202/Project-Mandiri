<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InquiryController extends Controller
{
    public function index()
    {
        $inquiries = Transaction::whereHas('aircraft', function($query) {
                $query->where('seller_id', Auth::id());
            })
            ->with('aircraft', 'buyer')
            ->latest()
            ->paginate(10);

        return view('seller.inquiries.index', compact('inquiries'));
    }

//    update status

    public function updateStatus(Request $request, Transaction $transaction)
    {
        // validasi untuk memastikan status
        $request->validate(['status' => 'required|in:pending,contacted,closed']);

        // update status di database
        $transaction->update(['status' => $request->status]);

        return redirect()->route('inquiries.index')->with('success', 'Inquiry status has been updated.');
    }


    //   method baru buat menghapus inquiry

    public function destroy(Transaction $transaction)
    {
        // hapus inquiry dari database
        $transaction->delete();

        return redirect()->route('inquiries.index')->with('success', 'Inquiry has been deleted.');
    }
}
