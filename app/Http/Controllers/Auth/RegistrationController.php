<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(): View
    {
        return view('auth.register-options');
    }

    public function company(): View
    {
        return view('auth.register-company');
    }

    public function counsellor(): View
    {
        return view('auth.register-counsellor');
    }
}