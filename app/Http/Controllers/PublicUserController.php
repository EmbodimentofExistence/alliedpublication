<?php

namespace App\Http\Controllers;

use App\Models\PublicUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;

class PublicUserController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique('public_users', 'email')],
            'mobile_number' => ['required', 'string', 'max:20', Rule::unique('public_users', 'mobile_number')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'user_district' => ['required', 'integer', 'exists:user_districts,id'],
            'user_city' => ['required', 'string', 'max:120'],
            'user_school' => ['required', 'string', 'max:180'],
            'user_category' => ['required', 'integer', 'exists:user_roles,id'],
        ]);

        $googleProfile = $request->session()->get('google_profile');

        $user = PublicUser::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'mobile_number' => $validated['mobile_number'],
            'password' => Hash::make($validated['password']),
            'user_district' => $validated['user_district'],
            'user_city' => $validated['user_city'],
            'user_school' => $validated['user_school'],
            'user_category' => $validated['user_category'],
            'status' => 0,
            'google_id' => is_array($googleProfile) && ($googleProfile['email'] ?? null) === $validated['email']
                ? ($googleProfile['id'] ?? null)
                : null,
        ]);

        $request->session()->forget('google_profile');

        return redirect()->route('login')->with('message', 'Registration submitted successfully. An administrator must approve your account before you can sign in.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'useremail' => ['required', 'email'],
            'userpassword' => ['required', 'string'],
        ]);

        $user = PublicUser::where('email', $credentials['useremail'])->first();

        if ($user && (int) $user->status !== 1) {
            return back()->withErrors(['useremail' => 'Your account is awaiting administrator approval.']);
        }

        if (! Auth::guard('web')->attempt([
            'email' => $credentials['useremail'],
            'password' => $credentials['userpassword'],
            'status' => 1,
        ], $request->boolean('remember'))) {
            return back()->withErrors(['useremail' => 'The provided credentials are incorrect.'])->onlyInput('useremail');
        }

        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function forgetPassword(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        Password::broker('public_users')->sendResetLink($request->only('email'));

        return back()->with('message', 'If an account exists for that email, a password reset link has been sent.');
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('frontend.changepassword', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::broker('public_users')->reset(
            $validated,
            function (PublicUser $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => null,
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('message', 'Your password has been reset successfully. You can now sign in.')
            : back()->withErrors(['email' => 'This password reset link is invalid or expired.']);
    }

    public function getPublicUserDetails()
    {
        $publicUsersDetails = Auth::guard('web')->user();

        return view('frontend.dashboard', compact('publicUsersDetails'));
    }

    public function acceptuser()
    {
        $acceptUser = DB::table('public_users')
            ->join('user_districts', 'public_users.user_district', '=', 'user_districts.id')
            ->join('user_roles', 'public_users.user_category', '=', 'user_roles.id')
            ->select('public_users.*', 'user_districts.title as district_title', 'user_roles.title as role_title')
            ->where('public_users.status', 0)
            ->get();

        $acceptUserData = DB::table('public_users')
            ->join('user_districts', 'public_users.user_district', '=', 'user_districts.id')
            ->join('user_roles', 'public_users.user_category', '=', 'user_roles.id')
            ->select('public_users.*', 'user_districts.title as district_title', 'user_roles.title as role_title')
            ->where('public_users.status', 1)
            ->get();

        return view('backend.acceptuser', compact('acceptUser', 'acceptUserData'));
    }

    public function updateUser(Request $request, $id)
    {
        $acceptUser = PublicUser::findOrFail($id);
        $acceptUser->status = 1;
        $acceptUser->save();

        return redirect('/acceptuser')->with('message', 'User has been accepted successfully');
    }
}
