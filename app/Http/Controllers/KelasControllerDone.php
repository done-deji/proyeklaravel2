<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelasControllerDone extends Controller
{
    public function index()
    {
        $kelas = DB::table('t_kelas_done')->get();
        return view('kelas.index', compact('kelas'));
    }
}