<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bills;
use App\Models\Clients;
use Carbon\Carbon;

class BillsController extends Controller
{
public function index()
{
    $bills = Bills::whereNull('date_archived')
        ->orderBy('payment_date', 'desc')
        ->paginate(10);

    $clients = Clients::with('plan')
        ->whereNull('date_archived')
        ->get();

    $months = [];

    foreach ($clients as $client) {

        if (!$client->date_registered) continue;

        $today = Carbon::now();

        $planPrice = $client->plan->price ?? 0;

        $cycleStart = $client->reconnection_date
            ? Carbon::parse($client->reconnection_date)
            : Carbon::parse($client->date_registered);

        $existingBills = Bills::where('client_id', $client->client_id)
            ->pluck('due_date')
            ->map(fn($date) => Carbon::parse($date)->format('Y-m'));

        $cursor = $cycleStart->copy()->addMonth();

        while ($cursor->lessThanOrEqualTo($today)) {

            $monthKey = $cursor->format('Y-m');

            if (!$existingBills->contains($monthKey)) {

                $months[$client->client_id][] = [
                    'label' => $cursor->format('F Y'),
                    'date' => $cursor->toDateString(),
                    'client_id' => $client->client_id,
                    'plan' => $planPrice,
                ];
            }

            $cursor->addMonth();
        }
    }

    return view('dashboard.bills', compact('bills', 'clients', 'months'));
}



    // 🔴 ARCHIVED BILLS
    public function archived()
    {
        $bills = Bills::whereNotNull('date_archived')
            ->orderBy('date_archived', 'desc')
            ->paginate(7);

        $clients = Clients::whereNull('date_archived')->get();

        $months = [];

    foreach ($clients as $client) {

        if (!$client->date_registered) {
            continue;
        }

        $registered = Carbon::parse($client->date_registered);
        $today = Carbon::now();

        $existingBills = Bills::where('client_id', $client->client_id)
            ->pluck('due_date')
            ->map(fn($date) => Carbon::parse($date)->format('Y-m'));

        $cursor = $registered->copy()->addMonth(); 

        while ($cursor->lessThanOrEqualTo($today)) {

            $monthKey = $cursor->format('Y-m');

            if (!$existingBills->contains($monthKey)) {

                $months[] = [
                    'client_id' => $client->client_id,
                    'label' => $cursor->format('F Y'),
                    'date' => $cursor->toDateString(),
                ];
            }

            $cursor->addMonth();
        }
    }

        return view('dashboard.bills', compact('bills', 'clients', 'months'));
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'billing_date' => ['required', 'date'],
        'amount' => ['required', 'numeric'],
        'client_id' => ['required', 'exists:clients,client_id'],
        'payment_date' => ['required', 'date'],
        'payment_method' => ['required', 'string'],
        'reference_number' => ['nullable', 'string'],
    ]);

    // GET CLIENT + PLAN
    $client = Clients::with('plan')->findOrFail($validated['client_id']);

    $planPrice = $client->plan->price ?? 0;
    $existingBalance = $client->balance ?? 0;

    // BILLING START
    $billingStart = Carbon::parse($validated['billing_date']);
    $dueDay = Carbon::parse($client->date_registered)->day;

    // MONTHS
    if ($request->type === 'advance') {
        $request->validate([
            'advance_months' => ['required', 'integer', 'min:2', 'max:12'],
        ]);

        $monthsToCreate = $request->advance_months;
    } else {
        $monthsToCreate = 1;
    }

    // PAYMENT TOTAL
    $totalPayment = $validated['amount'] * $monthsToCreate;

    // 🔥 FIXED BALANCE LOGIC
    $totalDue = $planPrice + $existingBalance;
    $newBalance = $totalDue - $totalPayment;

    if ($newBalance < 0) {
        $newBalance = 0;
    }

    // CREATE BILLS
    for ($i = 0; $i < $monthsToCreate; $i++) {

        $billing = $billingStart->copy()->addMonths($i);

        $dueDate = $billing->copy()->day(
            min($dueDay, $billing->daysInMonth)
        );

        Bills::create([
            'billing_date' => $billing->toDateString(),
            'due_date' => $dueDate->toDateString(),
            'amount' => $validated['amount'],
            'status' => 'Paid',
            'client_id' => $validated['client_id'],
            'payment_date' => $validated['payment_date'],
            'payment_method' => $validated['payment_method'],
            'reference_number' => $validated['reference_number'],
        ]);
    }

    // UPDATE CLIENT BALANCE
    $client->balance = $newBalance;
    $client->save();

    return redirect()->route('bills')->with('success', 'Bill Added Successfully!');
}

    // 🟡 UPDATE
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'billing_date' => ['required', 'date'],
            'due_date' => ['required', 'date'],
            'amount' => ['required', 'numeric'],
            'client_id' => ['required', 'exists:clients,client_id'],
        ]);

        $bill = Bills::findOrFail($id);
        $bill->update($validated);

        return redirect()->route('bills')->with('success', 'Bill Updated Successfully!');
    }

    // 🔴 ARCHIVE
    public function destroy($id)
    {
        $bill = Bills::findOrFail($id);
        $bill->date_archived = Carbon::now('Asia/Manila');
        $bill->save();

        return redirect()->route('bills')->with('success', 'Bill Archived Successfully!');
    }

    // 🔁 RESTORE
    public function restore($id)
    {
        $bill = Bills::findOrFail($id);
        $bill->update(['date_archived' => null]);

        return redirect()->route('bills.archived')->with('success', 'Bill Restored Successfully!');
    }

    // 🔍 SEARCH
    public function search(Request $request)
    {
        $search = $request->input('search');

        $bills = Bills::whereNull('date_archived')
            ->when($search, function ($query, $search) {
                $query->whereHas('client', function ($q) use ($search) {
                    $q->where('fullname', 'like', "%{$search}%");
                });
            })
            ->paginate(10);

        $clients = Clients::whereNull('date_archived')->get();

          $months = [];

    foreach ($clients as $client) {

        if (!$client->date_registered) {
            continue;
        }

        $registered = Carbon::parse($client->date_registered);
        $today = Carbon::now();

        $existingBills = Bills::where('client_id', $client->client_id)
            ->pluck('due_date')
            ->map(fn($date) => Carbon::parse($date)->format('Y-m'));

        $cursor = $registered->copy()->addMonth(); 

        while ($cursor->lessThanOrEqualTo($today)) {

            $monthKey = $cursor->format('Y-m');

            if (!$existingBills->contains($monthKey)) {

                $months[] = [
                    'client_id' => $client->client_id,
                    'label' => $cursor->format('F Y'),
                    'date' => $cursor->toDateString(),
                ];
            }

            $cursor->addMonth();
        }
    }

        return view('dashboard.bills', compact('bills', 'clients', 'search', 'months'));
    }

   
}

