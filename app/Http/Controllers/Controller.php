<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    /**
     * Cek apakah user sudah login.
     */
    protected function cekLogin(): ?RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return null;
    }

    /**
     * Batasi halaman hanya untuk Admin.
     */
    protected function cekAdmin(): ?RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (Auth::user()->role !== 'admin') {
            return redirect()->route('kasir.pos')->with('error', 'Akses ditolak! Halaman ini khusus untuk Admin.');
        }

        return null;
    }

    /**
     * Batasi halaman hanya untuk Kasir.
     */
    protected function cekKasir(): ?RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (Auth::user()->role !== 'kasir') {
            return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak! Halaman ini khusus untuk Kasir.');
        }

        return null;
    }
}
