<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;

class HomeController extends Controller
{

    public function ViewData()
    {
    $dosens = Dosen::all();
    return view('welcome', compact('dosens'));
    }
}
