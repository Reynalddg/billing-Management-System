<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payments;
use App\Models\Clients;
use App\Models\Bills;
use Carbon\Carbon;

class PaymentsController extends Controller
{
    // 🔵 ACTIVE
    public function index()
    {
        $payments = Payments::whereNull('date_archived')
            ->orderBy('payment_date', 'desc')
            ->paginate(10);

        $clients = Clients::whereNull('date_archived')->get();
        $bills = Bills::whereNull('date_archived')
        ->where('status', 'Unpaid')
    ->get();

        return view('dashboard.payments', compact('payments', 'clients', 'bills'));
    }

    public function archived()
    {
        $payments = Payments::whereNotNull('date_archived')
            ->orderBy('date_archived', 'desc')
            ->paginate(7);

        $clients = Clients::whereNull('date_archived')->get();
        $bills = Bills::whereNull('date_archived')->get();

        return view('dashboard.payments', compact('payments', 'clients', 'bills'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'payment_date' => ['required', 'date'],
        'payment_method' => ['required', 'string'],
        'reference_number' => ['nullable', 'string'],
        'client_id' => ['required', 'exists:clients,client_id'],
        'bill_id' => ['required', 'exists:bills,bill_id'],
    ]);

    $payment = Payments::create([
        'payment_date' => $validated['payment_date'],
        'payment_method' => $validated['payment_method'],
        'reference_number' => $validated['reference_number'],
        'client_id' => $validated['client_id'],
        'bill_id' => $validated['bill_id'],
        'user_id' => auth()->id(),
    ]);

    Bills::where('bill_id', $validated['bill_id'])
        ->update([
            'status' => 'Paid'
        ]);

    return redirect()->route('payments')
        ->with('success', 'Payment Added Successfully!');
}

    // 🟡 UPDATE
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'payment_date' => ['required', 'date'],
            'amount_paid' => ['required', 'numeric'],
            'payment_method' => ['required', 'string'],
            'reference_number' => ['nullable', 'string'],
        ]);

        $payment = Payments::findOrFail($id);
        $payment->update($validated);

        return redirect()->route('payments')->with('success', 'Payment Updated Successfully!');
    }

    // 🔴 ARCHIVE
    public function destroy($id)
    {
        $payment = Payments::findOrFail($id);
        $payment->date_archived = Carbon::now('Asia/Manila');
        $payment->save();

        return redirect()->route('payments')->with('success', 'Payment Archived Successfully!');
    }

    // 🔁 RESTORE
    public function restore($id)
    {
        $payment = Payments::findOrFail($id);
        $payment->update(['date_archived' => null]);

        return redirect()->route('payments.archived')->with('success', 'Payment Restored Successfully!');
    }

    // 🔍 SEARCH
    public function search(Request $request)
    {
        $search = $request->input('search');

        $payments = Payments::whereNull('date_archived')
            ->when($search, function ($query, $search) {
                $query->whereHas('client', function ($q) use ($search) {
                    $q->where('fullname', 'like', "%{$search}%");
                });
            })
            ->paginate(10);

        $clients = Clients::whereNull('date_archived')->get();
        $bills = Bills::whereNull('date_archived')->get();

        return view('dashboard.payments', compact('payments', 'clients', 'bills', 'search'));
    }


     public function getBills($client_id)
{
    $usedBillIds = Payments::pluck('bill_id')->toArray();

    $bills = Bills::where('client_id', $client_id)
        ->where('status', 'Unpaid')
        ->whereNotIn('bill_id', $usedBillIds)
        ->whereNull('date_archived')
        ->get();

    return response()->json($bills);
}

}