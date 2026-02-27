<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;


class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data real dari database
        $totalUser = User::count();


        return view('admin.dashboard', compact(
            'totalUser',


        ));
    }
}
