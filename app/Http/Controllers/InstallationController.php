<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Installation;
use App\Models\Clients;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendPasswordMail;
use Carbon\Carbon;

class InstallationController extends Controller
{
      public function index()
{
    $installations = Installation::where('status', 'Pending')
        ->whereNull('date_archived')
        ->paginate(10);

    $clients = Clients::whereNull('date_archived')->get();
  $technicians = User::whereNull('date_archived')
    ->where('role', 'technician')
    ->get();

   

    return view('dashboard.installations', compact(
        'installations',
        'clients',
        'technicians',
   
    ));
}

    public function archived()
    {
        $installations = Installation::where('status', 'Installed')
        ->whereNull('date_archived')
        ->paginate(10);

    $clients = Clients::whereNull('date_archived')->get();
  $technicians = User::whereNull('date_archived')
    ->where('role', 'technician')
    ->get();

   


        return view('dashboard.installations', compact('installations', 'clients', 'technicians'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'address' => ['required', 'string'],
            'client_id' => ['required', 'exists:clients,client_id'],
            'user_id' => ['required', 'exists:users,user_id'],
            'installation_date' => ['required', 'date'],
            'status' => ['required', 'string'],
        ]);

        Installation::create([
            'client_id' => $validated['client_id'],
            'address' => $validated['address'],
            'user_id' => $validated['user_id'],
            'installation_date' => $validated['installation_date'],
            'status' => $validated['status'],
            'date_created' => Carbon::now('Asia/Manila'),
        ]);

        return redirect()->route('installations')->with('success', 'Installation Added Successfully!');
    }

    public function update(Request $request, $id)
    {
         $validated = $request->validate([
            'address' => ['required', 'string'],
            'client_id' => ['required', 'exists:clients,client_id'],
            'technician_id' => ['required', 'exists:technicians,technician_id'],
            'installation_date' => ['required', 'date'],
            'date_installed' => ['required', 'date_format:Y-m-d\TH:i'],
            'status' => ['required', 'string'],
        ]);

        $installation = Installation::findOrFail($id);
        $installation->update($validated);

        return redirect()->route('installations')->with('success', 'Installation Updated Successfully!');
    }

    // 🔴 ARCHIVE
    public function destroy($id)
    {
        $installation = Installation::findOrFail($id);
        $installation->date_archived = Carbon::now('Asia/Manila');
        $installation->save();

        return redirect()->route('installations')->with('success', 'Installation Archived Successfully!');
    }

    // 🔁 RESTORE
    public function restore($id)
    {
        $installation = Installation::findOrFail($id);
        $installation->update(['date_archived' => null]);

        return redirect()->route('installations.archived')->with('success', 'Installation Restored Successfully!');
    }

    // 🔍 SEARCH
    public function search(Request $request)
    {
        $search = $request->input('search');

        $installations = Installation::whereNull('date_archived')
            ->when($search, function ($query, $search) {
                $query->whereHas('client', function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%");
                })
                ->orWhereHas('technician', function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%");
                })
                ->orWhere('status', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('dashboard.installations', compact('installations', 'search'));
    }

public function techIndex()
{
    $today = Carbon::today('Asia/Manila');

    $installations = Installation::where(function ($query) use ($today) {

        $query->where('status', 'Pending')
              ->orWhere(function ($q) use ($today) {
                  $q->where('status', 'Installed')
                    ->whereDate('date_installed', $today);
              });

    })
    ->orderByRaw("FIELD(status, 'Pending', 'Installed')")
    ->orderBy('installation_date', 'asc')
    ->paginate(10);

    return view('techDashboard.install', compact('installations'));
}

public function markAsDone($id)
{
    $installation = Installation::findOrFail($id);

    $installation->update([
        'status' => 'Installed',
        'date_installed' => Carbon::now('Asia/Manila'),
        // NO archive yet
    ]);

    return redirect()->back()->with('success', 'Installation marked as Installed!');
}
}
