<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanduanController extends Controller
{
    public function index()
    {
        // Menentukan role user
        $role = Auth::check() ? Auth::user()->role : 'guest';

        // Mengirim data ke view
        return view('panduan.index', [
            'pageTitle' => 'Panduan Penggunaan AnalystHub',
            'role' => $role
        ]);
    }
}