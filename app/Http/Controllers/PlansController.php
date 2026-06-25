<?php

namespace App\Http\Controllers;
use App\Models\Plans;
use Carbon\Carbon;
use Illuminate\Http\Request;


class PlansController extends Controller
{
    
    public function index()
    {
        $plans = Plans::whereNull('date_archived')
                        ->orderBy('plan_name', 'asc')
                        ->paginate(10);

        return view('dashboard.plans', compact('plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plan_name' => ['required', 'string', 'max:255'],
            'speed' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric'],
            'status' => ['required', 'string', 'max:255'],
            
        ]);

        try {
            Plans::create([
                'plan_name' => $validated['plan_name'],
                'speed' => $validated['speed'],
                'price' => $validated['price'],
                'status' => $validated['status']
            ]);

                return redirect()->route('plans')->with('success', 'New Plans Added Successfully!');

        } catch (\Exception $e) {
                return redirect()->back()->with('error', $e->getMessage());
        }

    }

    public function update(Request $request, $id)
    {
          $validated = $request->validate([
            'plan_name' => ['required', 'string', 'max:255'],
            'speed' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric'],
            'status' => ['required', 'string', 'max:255'],
            
        ]);

        try {
            $plan = Plans::findOrFail($id);
            $plan->update($validated);

            return redirect()->route('plans')->with('success', 'Plans Updated Successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed To Update Plans. Please Try Again Later');
        }
    }

    public function destroy($id)
    {
        try {

            $semester = Plans::findOrFail($id);
            $semester->date_archived = Carbon::now('Asia/Manila');
            $semester->save();

            return redirect()->route('plans')->with('success', 'Plans Archived Successfully');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed To Archived Plans. Please Try Again Later.');
        }
    }

    public function archived()
{
      $plans = Plans::whereNotNull('date_archived')
                ->paginate(7);

    return view('dashboard.plans', compact('plans'));
}

public function restore($id)
    {
        $plan = Plans::findOrFail($id);
        $plan->update(['date_archived' => null]);

        return redirect()->route('plans.archived')->with('success', 'Plan Restored Successfully.');

    }

public function search(Request $request)
{
    $search = $request->input('search');

    $plans = Plans::whereNull('date_archived')
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('plan_name', 'like', "%{$search}%")
                  ->orWhere('speed', 'like', "%{$search}%")
                  ->orWhere('price', 'like', "%{$search}%")
                  ->orWhere('installation_fee', 'like', "%{$search}%");
            });
        })
        ->paginate(10);

   
    return view('dashboard.plans', compact('plans', 'search'));
}

}
