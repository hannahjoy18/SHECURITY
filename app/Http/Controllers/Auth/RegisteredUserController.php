<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:30'],
            'gender'         => ['required', 'in:Male,Female,Other,Prefer not to say'],
            'address'        => ['required', 'string', 'max:255'],
            'email'          => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'       => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create($data); // password is hashed by the model cast

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('inbox');
    }
}