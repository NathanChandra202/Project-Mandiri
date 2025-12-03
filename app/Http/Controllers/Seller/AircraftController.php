<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Aircraft;
use App\Models\Jenis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AircraftController extends Controller
{
    public function index()
    {
        $aircrafts = Aircraft::where('seller_id', Auth::id())->latest()->paginate(5);
        return view('seller.aircraft.index', compact('aircrafts'));
    }

    public function create()
    {
        $jenis = Jenis::all();
        return view('seller.aircraft.create', compact('jenis'));
    }

    public function store(Request $request)
{
    //validasi form
    $request->validate([
        'name' => 'required|string|max:255',
        'jenis_id' => 'required|exists:jenis,jenis_id',
        'type' => 'required|in:Private,Commercial,Helicopter',
        'image_url' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi gambar
        'price' => 'required|numeric',
        'year' => 'required|digits:4|integer|min:1900',
        'hours_flown' => 'required|integer',
        'location' => 'required|string|max:255',
    ]);

    // 2. upload gambar
    $image = $request->file('image_url');
    $image->storeAs('aircrafts', $image->hashName(), 'public'); // Perintah untuk menyimpan

    // 3. simpen ke db
    Aircraft::create($request->except('image_url') + [
        'image_url' => $image->hashName(),
        'seller_id' => Auth::id()
    ]);

    return redirect()->route('aircraft.index')->with('success', 'Aircraft added successfully!');
}

    public function edit(Aircraft $aircraft)
    {
        if ($aircraft->seller_id != Auth::id()) {
            abort(403);
        }
        $jenis = Jenis::all();
        return view('seller.aircraft.edit', compact('aircraft', 'jenis'));
    }

    public function update(Request $request, Aircraft $aircraft)
    {
        if ($aircraft->seller_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'jenis_id' => 'required|exists:jenis,jenis_id',
            'type' => 'required|in:Private,Commercial,Helicopter',
            'price' => 'required|numeric',
            'year' => 'required|digits:4|integer|min:1900',
            'hours_flown' => 'required|integer',
            'location' => 'required|string|max:255',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except('image_url');

        if ($request->hasFile('image_url')) {
            $image = $request->file('image_url');
            $image->storeAs('public/aircrafts', $image->hashName());
            Storage::delete('public/aircrafts/' . $aircraft->image_url);
            $data['image_url'] = $image->hashName();
        }

        $aircraft->update($data);

        return redirect()->route('aircraft.index')->with('success', 'Aircraft updated successfully!');
    }

    public function destroy(Aircraft $aircraft)
    {
        if ($aircraft->seller_id != Auth::id()) { abort(403); }
        $aircraft->delete();
        return redirect()->route('aircraft.index')->with('success', 'Aircraft moved to trash!');
    }

    public function trash()
    {
        $aircrafts = Aircraft::onlyTrashed()->where('seller_id', Auth::id())->paginate(5);
        return view('seller.aircraft.trash', compact('aircrafts'));
    }

    public function restore($id)
    {
        $aircraft = Aircraft::onlyTrashed()->where('seller_id', Auth::id())->findOrFail($id);
        $aircraft->restore();
        return redirect()->route('aircraft.trash')->with('success', 'Aircraft restored!');
    }

    public function forceDelete($id)
    {
        $aircraft = Aircraft::onlyTrashed()->where('seller_id', Auth::id())->findOrFail($id);
        Storage::delete('public/aircrafts/' . $aircraft->image_url);
        $aircraft->forceDelete();
        return redirect()->route('aircraft.trash')->with('success', 'Aircraft deleted permanently!');
    }
}
