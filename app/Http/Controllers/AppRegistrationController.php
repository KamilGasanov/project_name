<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Laravel\Sanctum\PersonalAccessToken;

class AppRegistrationController extends Controller
{
    private const TOKEN_SESSION_KEY = 'lab9.access_token_id';

    public function showRegistrationForm(): View
    {
        return view('lab9::register');
    }

    public function showLoginForm(): View
    {
        return view('lab9::login');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['bail', 'required', 'string', 'min:8', 'confirmed',
                function (string $attribute, string $value, \Closure $fail): void {
                    if (strlen($value) > 72 || str_contains($value, "\0")) {
                        $fail('Пароль должен занимать не более 72 байт и не содержать нулевой символ.');
                    }
                },
            ],
        ], [
            'name.required' => 'Введите имя.',
            'email.required' => 'Введите адрес электронной почты.',
            'email.email' => 'Введите корректный адрес электронной почты.',
            'email.unique' => 'Этот адрес уже зарегистрирован.',
            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен содержать не менее 8 символов.',
            'password.confirmed' => 'Пароли должны совпадать.',
        ]);

        $user = new User($data);
        $user->role()->associate(Role::where('code', Role::READER)->first());
        $user->save();

        return redirect()->route('lab9.login')->with('status', 'Аккаунт создан. Теперь войдите.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Введите адрес электронной почты.',
            'email.email' => 'Введите корректный адрес электронной почты.',
            'password.required' => 'Введите пароль.',
        ]);

        $guard = Auth::guard('web');
        if (! $guard->attempt($credentials)) {
            throw ValidationException::withMessages(['email' => 'Неверный email или пароль.']);
        }

        $request->session()->regenerate();
        $token = $guard->user()->createToken('lab9', ['account:read'], now()->addHours(2))->accessToken;
        $request->session()->put(self::TOKEN_SESSION_KEY, $token->getKey());

        return redirect()->route('lab9.home');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();
        $tokenId = $request->session()->get(self::TOKEN_SESSION_KEY);
        $token = $user->currentAccessToken();

        if ($tokenId !== null) {
            $user->tokens()->whereKey($tokenId)->delete();
        } elseif ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('lab9.home');
    }
}
