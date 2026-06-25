<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Areas;
use App\Models\Clients;

use Carbon\Carbon;

class AreasController extends Controller
{
     public function index()
    {
        $areas = Areas::whereNull('date_archived')
                        ->orderBy('area_name', 'asc')
                        ->paginate(10);

        return view('dashboard.areas', compact('areas'));
    }

     public function archived()
{
      $areas = Areas::whereNotNull('date_archived')
                ->paginate(7);

    return view('dashboard.areas', compact('areas'));
}

public function store(Request $request)
    {
        $validated = $request->validate([
            'area_name' => ['required', 'string', 'max:255'],
            
        ]);

        try {
            Areas::create([
                'area_name' => $validated['area_name'],
            ]);

                return redirect()->route('areas')->with('success', 'New Areas Added Successfully!');

        } catch (\Exception $e) {
                return redirect()->back()->with('error', $e->getMessage());
        }

    }

    public function update(Request $request, $id)
    {
          $validated = $request->validate([
            'area_name' => ['required', 'string', 'max:255'],
            
        ]);

        try {
            $area = Areas::findOrFail($id);
            $area->update($validated);

            return redirect()->route('areas')->with('success', 'Area Updated Successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed To Update Area. Please Try Again Later');
        }
    }

    public function destroy($id)
    {
        try {

            $area = Areas::findOrFail($id);
            $area->date_archived = Carbon::now('Asia/Manila');
            $area->save();

            return redirect()->route('areas')->with('success', 'Area Archived Successfully');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed To Archived Plans. Please Try Again Later.');
        }
    }

public function restore($id)
    {
        $area = Areas::findOrFail($id);
        $area->update(['date_archived' => null]);

        return redirect()->route('areas.archived')->with('success', 'Area Restored Successfully.');

    }

public function search(Request $request)
{
    $search = $request->input('search');

    $areas = Areas::whereNull('date_archived')
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('area_name', 'like', "%{$search}%");
            });
        })
        ->paginate(10);

   
    return view('dashboard.areas', compact('areas', 'search'));
}


public function getClientsByArea($id)
{
    $area = Areas::findOrFail($id);

    $clients = Clients::where('area_id', $id)
        ->orderBy('fullname', 'asc')
        ->get();

    return response()->json([
        'area' => $area->area_name,
        'clients' => $clients
    ]);
}

}


