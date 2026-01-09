<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class ConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     */
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    /**
     * Confirm the user's password.
     */
    public function store(Request $request): RedirectResponse
    {
        if (! hash_equals((string) $request->session()->get('auth.password_confirmed_at'), (string) now()->timestamp)) {
            $request->validateWithBag('confirmPassword', [
                'password' => ['required', 'current-password'],
            ]);

            $request->session()->put('auth.password_confirmed_at', now()->timestamp);
        }

        return redirect()->intended();
    }
}
