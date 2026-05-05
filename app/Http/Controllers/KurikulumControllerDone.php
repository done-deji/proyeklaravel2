<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KurikulumControllerDone extends Controller
{
    public function index()
    {
        $kurikulum = DB::table('t_kurikulum_done')->get();
        return view('kurikulum.index', compact('kurikulum'));
    }
}