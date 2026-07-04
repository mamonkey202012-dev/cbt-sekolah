<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan halaman pendaftaran.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Tangani permintaan pendaftaran pengguna baru.
     */
    public function store(Request $request): RedirectResponse
    {
        // AMAN: Seluruh aturan validasi dibungkus dengan array()
        $request->validate(array(
            'name' => array('required', 'string', 'max:255'),
            'email' => array('required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class),
            'password' => array('required', 'confirmed', Rules\Password::defaults()),
        ));

        $user = User::create(array(
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ));

        event(new Registered($user));

        Auth::login($user);

        // Mengalihkan pendaftar baru (Siswa) ke halaman dashboard khusus siswa
        $destination = $user->getRedirectRouteName();

        return redirect(route($destination, absolute: false));
    }
}