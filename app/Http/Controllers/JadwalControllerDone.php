<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalControllerDone extends Controller
{
    public function index()
    {
        $jadwal = DB::table('t_jadwal_done')->get();
        return view('jadwal.index', compact('jadwal'));
    }
}