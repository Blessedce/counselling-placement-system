<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class CounsellorRegistrationController extends Controller
{
    /**
     * Register a new counsellor.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'employee_number' => [
                'required',
                'string',
                'max:100',
                'unique:counsellor_profiles,employee_number',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'lowercase',
                'max:255',
                'unique:users,email',
            ],

            'phone' => ['required', 'string', 'max:30'],
            'department' => ['required', 'string', 'max:255'],
            'qualification' => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'professional_bio' => ['nullable', 'string', 'max:5000'],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        $counsellorRole = Role::where('name', 'Counsellor')->first();

        if (!$counsellorRole) {
            throw ValidationException::withMessages([
                'email' => 'Counsellor registration is currently unavailable. Please contact the administrator.',
            ]);
        }

        $user = DB::transaction(function () use ($validated, $counsellorRole) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'is_active' => true,
            ]);

            $user->role()->associate($counsellorRole);
            $user->save();

            $user->counsellorProfile()->create([
                'employee_number' => $validated['employee_number'],
                'phone' => $validated['phone'],
                'department' => $validated['department'],
                'qualification' => $validated['qualification'],
                'specialization' => $validated['specialization'],
                'professional_bio' => $validated['professional_bio'] ?? null,
                'approval_status' => 'pending',
            ]);

            return $user;
        });

        event(new Registered($user));

        return redirect()
            ->route('login')
            ->with('status', 'Your counsellor registration has been submitted successfully. You can sign in after your account has been approved by the administrator.');
    }
}
