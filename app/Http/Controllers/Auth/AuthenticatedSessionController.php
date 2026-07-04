<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman masuk.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Tangani permintaan otentikasi masuk.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Mengalihkan pengguna ke portal masing-masing secara dinamis sesuai role
        $destination = $request->user()->getRedirectRouteName();

        return redirect()->intended(route($destination, absolute: false));
    }

    /**
     * Hancurkan sesi otentikasi (Keluar).
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}