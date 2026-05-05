<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NilaiControllerDone extends Controller
{
    public function index()
    {
        $nilai = DB::table('t_nilai_done')->get();
        return view('nilai.index', compact('nilai'));
    }
}