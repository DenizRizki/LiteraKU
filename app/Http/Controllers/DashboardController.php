<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quote;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil 3 quote terbaru sebagai tema baca hari ini
        $quotes = Quote::latest()->take(3)->get();

        return view('dashboard', compact('quotes'));
    }
}
