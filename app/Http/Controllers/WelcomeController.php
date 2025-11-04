<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WelcomeController extends Controller
{
    public function index()
    {
        $alat = Alat::all(); 
        return view('welcome', ['alat'=>$alat]);
    }
    
}