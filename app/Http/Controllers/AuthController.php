<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\Region;
use App\Models\Department;
use App\Models\Commune;
use App\Models\SousPrefecture;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();
            
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Votre compte a été désactivé. Contactez l\'administrateur.',
                ]);
            }

            $user->update(['last_login_at' => now()]);
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard.v2'));
        }

        throw ValidationException::withMessages([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ]);
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        $regions = Region::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();
        $communes = Commune::where('is_active', true)->get();
        $sousPrefectures = SousPrefecture::where('is_active', true)->get();

        return view('auth.register', compact('regions', 'departments', 'communes', 'sousPrefectures'));
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,superviseur,agent,observateur',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'region_id' => 'nullable|exists:regions,id',
            'department_id' => 'nullable|exists:departments,id',
            'commune_id' => 'nullable|exists:communes,id',
            'sous_prefecture_id' => 'nullable|exists:sous_prefectures,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'address' => $request->address,
            'region_id' => $request->region_id,
            'department_id' => $request->department_id,
            'commune_id' => $request->commune_id,
            'sous_prefecture_id' => $request->sous_prefecture_id,
        ]);

        Auth::login($user);

        return redirect()->route('dashboard.v2')->with('success', 'Compte créé avec succès !');
    }

    /**
     * Get departments by region.
     */
    public function getDepartments(Request $request)
    {
        $departments = Department::where('region_id', $request->region_id)
            ->where('is_active', true)
            ->get();

        return response()->json($departments);
    }

    /**
     * Get communes by department.
     */
    public function getCommunes(Request $request)
    {
        $communes = Commune::where('department_id', $request->department_id)
            ->where('is_active', true)
            ->get();

        return response()->json($communes);
    }

    /**
     * Get sous prefectures by department.
     */
    public function getSousPrefectures(Request $request)
    {
        $sousPrefectures = SousPrefecture::where('department_id', $request->department_id)
            ->where('is_active', true)
            ->get();

        return response()->json($sousPrefectures);
    }
}
