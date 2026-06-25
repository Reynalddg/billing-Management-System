<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendPasswordMail;


class TechnicianController extends Controller
{
     public function index()
{
    $technicians = User::where('role', 'Technician')
        ->whereNull('date_archived')
        ->orderBy('first_name', 'asc')
        ->paginate(10);

    return view('dashboard.technicians', compact('technicians'));
}

    public function archived()
    {
        $technicians = User::whereNotNull('date_archived')
            ->orderBy('date_archived', 'desc')
            ->paginate(7);

        return view('dashboard.technicians', compact('technicians'));
    }

  public function store(Request $request)
{
    $validated = $request->validate([
        'first_name' => 'required|string',
        'middle_name' => 'nullable|string',
        'last_name' => 'required|string',
        'contact_number' => 'required|string',
        'suffix' => 'nullable|string',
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
            'suffix' => $validated['suffix'],
            'contact_number' => $validated['contact_number'],
            'email' => $validated['email'],
            'password' => bcrypt($generatedPassword),
            'role' => 'technician',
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

        return redirect()->route('technicians')
            ->with('success', 'User added successfully!');

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }
}
   

    public function update(Request $request, $id)
    {
         $validated = $request->validate([
            'first_name' => ['required', 'string'],
            'middle_name' => ['nullable', 'string'],
            'last_name' => ['required', 'string'],
            'suffix' => ['nullable', 'string'],
            'contact_number' => ['required', 'string'],
            'status' => ['required', 'string'],
        ]);

        $technician = User::findOrFail($id);
        $technician->update($validated);

        return redirect()->route('technicians')->with('success', 'Technician Updated Successfully!');
    }


    public function destroy($id)
    {
        $technician = User::findOrFail($id);
        $technician->date_archived = Carbon::now('Asia/Manila');
        $technician->save();

        return redirect()->route('technicians')->with('success', 'Technician Archived Successfully!');
    }

   
    public function restore($id)
    {
        $technician = User::findOrFail($id);
        $technician->update(['date_archived' => null]);

        return redirect()->route('technicians.archived')->with('success', 'Technician Restored Successfully!');
    }


    public function search(Request $request)
    {
        $search = $request->input('search');

        $technicians = User::whereNull('date_archived')
            ->when($search, function ($query, $search) {
                $query->where('full_name', 'like', "%{$search}%")
                      ->orWhere('contact_number', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('dashboard.technicians', compact('technicians', 'search'));
    }

    
}
