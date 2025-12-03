<?php

namespace App\Http\Controllers;

use App\Models\Aircraft;
use App\Models\CaraBayar;
use Illuminate\Http\Request;

class PublicController extends Controller
{

    public function catalog()
    {
        $aircrafts = Aircraft::with('seller')->latest()->paginate(9);
        return view('catalog', compact('aircrafts'));
    }

    public function show($id)
    {
        $aircraft = Aircraft::with('seller', 'jenis')->findOrFail($id);
        $caraBayarOptions = CaraBayar::all();
        return view('detail', compact('aircraft', 'caraBayarOptions'));
    }




}
