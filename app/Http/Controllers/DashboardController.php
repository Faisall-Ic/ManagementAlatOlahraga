<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // dd(Auth::user());
        $alat = Alat::latest()->paginate(10); 
        return view('dashboard', compact('alat'));
    }
}
