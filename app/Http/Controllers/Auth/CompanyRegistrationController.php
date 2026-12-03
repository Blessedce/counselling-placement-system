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

class CompanyRegistrationController extends Controller
{
    /**
     * Register a new company.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],

            'registration_number' => [
                'required',
                'string',
                'max:100',
                'unique:company_profiles,registration_number',
            ],

            'industry' => [
                'required',
                'string',
                'in:Information Technology,Accounting and Finance,Banking and Insurance,Education,Healthcare,Engineering and Construction,Manufacturing,Agriculture,Hospitality and Tourism,Retail and Trade,Telecommunications,Government and Public Sector,Non-Governmental Organisation,Other',
            ],

            'contact_person' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'email',
                'lowercase',
                'max:255',
                'unique:users,email',
            ],

            'phone' => ['required', 'string', 'max:30'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        $companyRole = Role::where('name', 'Company')->first();

        if (!$companyRole) {
            throw ValidationException::withMessages([
                'email' => 'Company registration is currently unavailable. Please contact the administrator.',
            ]);
        }

        $user = DB::transaction(function () use ($validated, $companyRole) {

            $user = User::create([
                'name' => $validated['contact_person'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'is_active' => true,
            ]);

            $user->role()->associate($companyRole);
            $user->save();

            $user->companyProfile()->create([
                'company_name' => $validated['company_name'],
                'registration_number' => $validated['registration_number'],
                'industry' => $validated['industry'],
                'contact_person' => $validated['contact_person'],
                'phone' => $validated['phone'],
                'website' => $validated['website'] ?? null,
                'address' => $validated['address'],
                'verification_status' => 'pending',
            ]);

            return $user;
        });

        event(new Registered($user));

        return redirect()
            ->route('login')
            ->with('status', 'Your company registration has been submitted successfully. You can sign in after your account has been approved by the administrator.');
    }
}
