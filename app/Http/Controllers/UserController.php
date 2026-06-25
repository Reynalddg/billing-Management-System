<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendPasswordMail;
use Illuminate\Support\Str;
use App\Models\User;
use Carbon\Carbon;


class UserController extends Controller
{
    
 public function process(Request $request)
{
    $validated = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $email = $validated['email'];
    $cacheKey = 'login_attempts_' . Str::lower($email);
    $lockoutKey = 'login_lockout_' . Str::lower($email);
    $maxAttempts = 5;

    // LOCK CHECK
    if (Cache::has($lockoutKey)) {
        $seconds = Cache::get($lockoutKey) - time();
        return back()
            ->withInput()
            ->with('error', "Too many attempts. Try again in {$seconds} seconds.");
    }

    // GET USER (include archived check)
    $user = User::where('email', $email)->first();

    // ❌ BLOCK IF ARCHIVED
    if (!$user || $user->date_archived !== null) {
        return back()
            ->withInput()
            ->with('error', 'Account is archived and cannot login.');
    }

    // CHECK PASSWORD
    if (!Hash::check($validated['password'], $user->password)) {

        $attempts = Cache::get($cacheKey, 0) + 1;
        Cache::put($cacheKey, $attempts, now()->addMinutes(15));

        if ($attempts >= $maxAttempts) {
            Cache::put($lockoutKey, time() + 900, now()->addMinutes(15));
            return back()->with('error', 'Account locked for 15 minutes.');
        }

        $remaining = $maxAttempts - $attempts;

        return back()
            ->withInput()
            ->with('error', "Invalid credentials. {$remaining} attempt(s) left.");
    }

    // CHECK STATUS
    if ($user->status !== 'active') {
        return back()->with('error', 'Account inactive.');
    }

    // RESET ATTEMPTS
    Cache::forget($cacheKey);
    Cache::forget($lockoutKey);

    $request->session()->regenerate();

    Auth::login($user);

    // ROLE REDIRECT
    if ($user->role == 'admin') {
        return redirect('/areas')->with('success', 'Admin login successful!');
    }

    if ($user->role == 'staff') {
        return redirect('/areas')->with('success', 'Staff login successful!');
    }
    if ($user->role == 'technician') {
    return redirect()->route('install')
        ->with('success', 'Technician login successful!');
}

    Auth::logout();
    return redirect('/login')->with('error', 'Unauthorized role.');
}


    public function index()
    {
        $users = User::where('role', 'Staff')
        ->whereNull('date_archived')
        ->orderBy('first_name', 'asc')
        ->paginate(10);

        return view('dashboard.users', compact('users'));
    }

  public function store(Request $request)
{
    $validated = $request->validate([
        'first_name' => 'required|string',
        'middle_name' => 'nullable|string',
        'last_name' => 'required|string',
        'suffix' => 'nullable|string',
        'contact_number' => 'required|string',
        'email' => 'required|email|unique:users,email',
    ]);

    $randomPart = Str::upper(Str::random(4));
    $generatedPassword = "MCCC-" . $randomPart;

    try {

        // SAVE USER FIRST
        $user = User::create([
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'],
            'last_name' => $validated['last_name'],
            'contact_number' => $validated['contact_number'],
            'suffix' => $validated['suffix'],
            'email' => $validated['email'],
            'password' => bcrypt($generatedPassword),
            'role' => 'staff',
            'status' => 'Active',
        ]);

        // FULL NAME BUILD
        $fullName = $user->first_name
            . ($user->middle_name ? ' ' . $user->middle_name : '')
            . ' ' . $user->last_name
            . ($user->suffix ? ' ' . $user->suffix : '');

        // SEND EMAIL
        Mail::to($user->email)->send(
            new SendPasswordMail($fullName, $user->email, $generatedPassword)
        );

        return redirect()->route('users')
            ->with('success', 'User added successfully!');

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }
}

  public function update(Request $request, $id)
{
    $validated = $request->validate([
        'first_name' => 'required|string',
        'middle_name' => 'nullable|string',
        'last_name' => 'required|string',
        'suffix' => 'nullable|string',
        'email' => 'required|email',
        'role' => 'required|string',
        'status' => 'required|string',
    ]);

    try {
        $user = User::findOrFail($id);

        $emailChanged = $user->email !== $validated['email'];

        // UPDATE BASIC INFO
        $user->first_name = $validated['first_name'];
        $user->middle_name = $validated['middle_name'];
        $user->last_name = $validated['last_name'];
        $user->suffix = $validated['suffix'];
        $user->role = $validated['role'];
        $user->status = $validated['status'];

        // IF EMAIL CHANGED → GENERATE NEW PASSWORD + SEND EMAIL
        if ($emailChanged) {

            $randomPart = Str::upper(Str::random(4));
            $newPassword = "MCCC-" . $randomPart;

            $user->email = $validated['email'];
            $user->password = bcrypt($newPassword);

            $fullName = $user->first_name
                . ($user->middle_name ? ' ' . $user->middle_name : '')
                . ' ' . $user->last_name
                . ($user->suffix ? ' ' . $user->suffix : '');

            Mail::to($validated['email'])->send(
                new SendPasswordMail($fullName, $validated['email'], $newPassword)
            );
        }

        $user->save();

        return redirect()->route('users')
            ->with('success', 'User updated successfully!');

    } catch (\Exception $e) {
        return back()->with('error', 'Failed to update user.');
    }
}
    // ARCHIVED USERS
    public function archived()
    {
        $users = User::whereNotNull('date_archived')
            ->paginate(10);

        return view('dashboard.users', compact('users'));
    }

    // RESTORE USER
    public function restore($id)
    {
        $user = User::findOrFail($id);
        $user->update(['date_archived' => null]);

        return redirect()->route('users.archived')->with('success', 'User restored successfully!');
    }


     public function destroy($id)
    {
        try {

            $user = User::findOrFail($id);
            $user->date_archived = Carbon::now('Asia/Manila');
            $user->save();

            return redirect()->route('users')->with('success', 'User Archived Successfully');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed To Archived User. Please Try Again Later.');
        }
    }

    public function changePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:6|confirmed',
    ]);

    $user = Auth::user();

    // CHECK CURRENT PASSWORD
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->with('error', 'Current password is incorrect.');
    }

    // UPDATE PASSWORD
    $user->password = bcrypt($request->new_password);
    $user->save();

    return back()->with('success', 'Password updated successfully!');
}

    // SEARCH
    public function search(Request $request)
    {
        $search = $request->input('search');

        $users = User::whereNull('date_archived')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('role', 'like', "%{$search}%");
                });
            })
            ->paginate(10);

        return view('dashboard.users', compact('users', 'search'));
    }

        public function logout(Request $request){
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome');
    }

}
