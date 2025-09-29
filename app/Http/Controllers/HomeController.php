<?php

namespace App\Http\Controllers;

use App\Models\ProfilSekolah;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Guru;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application homepage.
     */
    public function index()
    {
        return view('home.index');
    }
}
