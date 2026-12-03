<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $email = Str::lower(trim($this->input('email')));

        $user = User::with([
            'role',
            'companyProfile',
            'counsellorProfile',
        ])
            ->where('email', $email)
            ->first();

        // Students must use their official ZCASU email address.
        if (
            $user &&
            $user->role?->name === 'Student' &&
            !Str::endsWith($email, '@zcasu.edu.zm')
        ) {
            $this->rejectLogin();
        }

        // Companies must be approved by an administrator.
        if (
            $user &&
            $user->role?->name === 'Company' &&
            $user->companyProfile?->verification_status !== 'approved'
        ) {
            $this->rejectLogin();
        }

        // Counsellors must be approved by an administrator.
        if (
            $user &&
            $user->role?->name === 'Counsellor' &&
            $user->counsellorProfile?->approval_status !== 'approved'
        ) {
            $this->rejectLogin();
        }

        // Authenticate only active accounts.
        if (!Auth::attempt([
            'email' => $email,
            'password' => $this->input('password'),
            'is_active' => true,
        ], $this->boolean('remember'))) {
            $this->rejectLogin();
        }

        RateLimiter::clear($this->throttleKey());
    }

    private function rejectLogin(): never
    {
        RateLimiter::hit($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(
            Str::lower($this->string('email')) . '|' . $this->ip()
        );
    }
}
