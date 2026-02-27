<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    function index()
    {
        return view('petugas.dashboard');
    }
}
