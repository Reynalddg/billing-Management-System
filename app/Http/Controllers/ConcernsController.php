<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Concerns;
use App\Models\Clients;
use App\Models\User;
use Carbon\Carbon;

class ConcernsController extends Controller
{
    public function index()
    {
        $concerns = Concerns::whereNull('date_archived')
            ->orderBy('status', 'asc')
            ->paginate(10);

        $clients = Clients::whereNull('date_archived')->get();
        $technicians = User::whereNull('date_archived')
            ->where('role', 'technician')
            ->get();

        return view('dashboard.concerns', compact('concerns', 'clients', 'technicians'));
    }

    public function archived()
    {
                $concerns = Concerns::where('status', 'Accomplished')
            ->orderBy('status', 'asc')
            ->paginate(10);

        $clients = Clients::whereNull('date_archived')->get();
        $technicians = User::whereNull('date_archived')
            ->where('role', 'technician')
            ->get();


        return view('dashboard.concerns', compact('concerns', 'clients', 'technicians'));
    }

    // 🟢 STORE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'concerns' => ['required', 'string'],
            'client_id' => ['required', 'exists:clients,client_id'],
            'user_id' => ['required', 'exists:users,user_id'],
        ]);

        Concerns::create([
            'concerns' => $validated['concerns'],
            'status' => 'Pending',
            'client_id' => $validated['client_id'],
            'user_id' => $validated['user_id'],
            'date_created' => Carbon::now('Asia/Manila'),
        ]);

        return redirect()->route('concerns')->with('success', 'Concern Added Successfully!');
    }

    // 🟡 UPDATE
    public function update(Request $request, $id)
    {
       $validated = $request->validate([
            'concerns' => ['required', 'string'],
            'status' => ['required', 'string'],
            'client_id' => ['required', 'exists:clients,client_id'],
            'technician_id' => ['required', 'exists:technicians,technician_id'],
        ]);

        $concern = Concerns::findOrFail($id);
        $concern->update($validated);

        return redirect()->route('concerns')->with('success', 'Concern Updated Successfully!');
    }

    // 🔴 ARCHIVE
    public function destroy($id)
    {
        $concern = Concerns::findOrFail($id);
        $concern->date_archived = Carbon::now('Asia/Manila');
        $concern->save();

        return redirect()->route('concerns')->with('success', 'Concern Archived Successfully!');
    }

    // 🔁 RESTORE
    public function restore($id)
    {
        $concern = Concerns::findOrFail($id);
        $concern->update(['date_archived' => null]);

        return redirect()->route('concerns.archived')->with('success', 'Concern Restored Successfully!');
    }

    // 🔍 SEARCH
    public function search(Request $request)
    {
        $search = $request->input('search');

        $concerns = Concerns::whereNull('date_archived')
            ->when($search, function ($query, $search) {
                $query->where('concerns', 'like', "%{$search}%")
                      ->orWhere('status', 'like', "%{$search}%")
                      ->orWhereHas('client', function ($q) use ($search) {
                          $q->where('full_name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('technician', function ($q) use ($search) {
                          $q->where('full_name', 'like', "%{$search}%");
                      });
            })
            ->paginate(10);

        return view('dashboard.concerns', compact('concerns', 'search'));
    }


 public function concernsIndex()
{
    $today = Carbon::today('Asia/Manila');

    $concerns = Concerns::with('client')
        ->where(function ($query) use ($today) {

            $query->where('status', 'Pending')
                  ->orWhere(function ($q) use ($today) {
                      $q->where('status', 'Accomplished')
                        ->whereDate('date_archived', $today);
                  });

        })
        ->orderByRaw("FIELD(status, 'Pending', 'Accomplished')")
        ->orderBy('date_archived', 'asc')
        ->paginate(10);

    return view('techDashboard.technical', compact('concerns'));
}

public function markAsDone($id)
{
    $concern = Concerns::findOrFail($id);

    $concern->update([
        'status' => 'Accomplished',
        'date_archived' => Carbon::now('Asia/Manila'),
    ]);

    return redirect()->back()->with('success', 'Concern marked as Accomplished!');
}

}
