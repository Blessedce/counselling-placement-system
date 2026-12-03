<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Register a new student.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'student_number' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z0-9-]+$/',
                'unique:student_profiles,student_number',
            ],

            'education_status' => [
                'required',
                'in:currently_studying,graduated',
            ],

            'faculty' => ['required', 'string', 'max:255'],
            'programme' => ['required', 'string', 'max:255'],

            'year_of_study' => [
                'required_if:education_status,currently_studying',
                'nullable',
                'integer',
                'min:1',
                'max:8',
            ],

            'graduation_year' => [
                'required_if:education_status,graduated',
                'nullable',
                'integer',
                'min:1980',
                'max:' . (date('Y') + 10),
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        // Generate the official ZCASU student email.
        $studentEmail = strtolower(trim($validated['student_number']))
            . '@zcasu.edu.zm';

        // Ensure the generated email is not already registered.
        if (User::where('email', $studentEmail)->exists()) {
            throw ValidationException::withMessages([
                'student_number' => 'This student number is already associated with an account.',
            ]);
        }

        $studentRole = Role::where('name', 'Student')->first();

        if (!$studentRole) {
            throw ValidationException::withMessages([
                'student_number' => 'Student registration is currently unavailable. Please contact the administrator.',
            ]);
        }

        $user = DB::transaction(function () use (
            $validated,
            $studentRole,
            $studentEmail
        ) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $studentEmail,
                'password' => $validated['password'],
                'is_active' => true,
            ]);

            $user->role()->associate($studentRole);
            $user->save();

            $user->studentProfile()->create([
                'student_number' => $validated['student_number'],
                'education_status' => $validated['education_status'],
                'faculty' => $validated['faculty'],
                'programme' => $validated['programme'],
                'year_of_study' => $validated['year_of_study'] ?? null,
                'graduation_year' => $validated['graduation_year'] ?? null,
            ]);

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
