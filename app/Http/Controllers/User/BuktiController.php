<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuktiController extends Controller
{
    public function index() {

        // Untuk sementara, tampilkan halaman kosong
        // Nanti bisa dikembangkan dengan model Pembayaran/Denda
        return view('User.Bukti.index');
    }
}
