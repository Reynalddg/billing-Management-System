<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Clients;
use App\Models\Areas;
use App\Models\Plans;
use App\Models\Bills;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ClientsController extends Controller
{
    public function index()
{
    $clients = Clients::whereNull('date_archived')
        ->orderBy('fullname', 'asc')
        ->paginate(10);

    $areas = Areas::whereNull('date_archived')->get();
    $plans = Plans::whereNull('date_archived')->get();

    return view('dashboard.clients', compact('clients', 'areas', 'plans'));
}

    public function archived()
    {
        $clients = Clients::whereNotNull('date_archived')
            ->orderBy('date_archived', 'desc')
            ->paginate(7);

    $areas = Areas::whereNull('date_archived')->get();
    $plans = Plans::whereNull('date_archived')->get();

        return view('dashboard.clients', compact('clients', 'areas', 'plans'));
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'fullname' => ['required', 'string', 'max:255'],
        'contact_number' => ['required', 'string', 'max:20'],
        'port' => ['nullable', 'string', 'max:50'],
        'address' => ['required', 'string'],
        'area_id' => ['required', 'exists:areas,area_id'],
        'plan_id' => ['required', 'exists:plans,plan_id'],
        'date_registered' => ['required', 'date'],
    ]);

    try {
        Clients::create([
            'fullname' => $validated['fullname'],
            'contact_number' => $validated['contact_number'],
            'port' => $validated['port'],
            'address' => $validated['address'],
            'area_id' => $validated['area_id'],
            'plan_id' => $validated['plan_id'],
            'status' => 'Active',
            'date_registered' => $validated['date_registered'], 
        ]);

        return redirect()->route('clients')->with('success', 'Client Added Successfully!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }
}

    // 🟡 UPDATE CLIENT
    public function update(Request $request, $id)
    {
       $validated = $request->validate([
        'fullname' => ['required', 'string', 'max:255'],
        'contact_number' => ['required', 'string', 'max:20'],
        'port' => ['nullable', 'string', 'max:50'],
        'address' => ['required', 'string'],
        'area_id' => ['required', 'exists:areas,area_id'],
        'plan_id' => ['required', 'exists:plans,plan_id'],
        'date_registered' => ['required', 'date'],
    ]);

        try {
            $client = Clients::findOrFail($id);
            $client->update($validated);

            return redirect()->route('clients')->with('success', 'Client Updated Successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed To Update Client.');
        }
    }

public function destroy($id)
{
    try {
        $client = Clients::with('plan')->findOrFail($id);

        $archiveDate = Carbon::now('Asia/Manila');
        $planPrice = $client->plan->price ?? 0;

        // 🔥 LAST PAID BILL (or registration if none)
        $lastPaidBill = Bills::where('client_id', $client->client_id)
            ->where('status', 'Paid')
            ->orderBy('due_date', 'desc')
            ->first();

        $lastPaidDate = $lastPaidBill
            ? Carbon::parse($lastPaidBill->due_date)
            : Carbon::parse($client->date_registered);

        // 🔥 START = NEXT MONTH AFTER LAST PAID (March 20 if Feb was last paid)
        $startDate = $lastPaidDate->copy()->addMonth();

        // 🔥 ALIGN TO 20TH (your billing cycle)
        $startDate->day = min(20, $startDate->daysInMonth);

        // 🔥 END DATE
        $endDate = $archiveDate;

        $monthsUnpaid = 0;

        // 🔥 LOOP MONTHLY (CORRECT CYCLE COUNT)
        while ($startDate->startOfMonth()->lte($endDate->startOfMonth())) {

            $monthsUnpaid++;

            $startDate->addMonth()->day(min(20, $startDate->daysInMonth));
        }

        // 🔥 TOTAL BALANCE TO ADD
        $unpaidTotal = $monthsUnpaid * $planPrice;

        // 🔥 UPDATE CLIENT
        $client->update([
            'date_archived' => $archiveDate,
            'status' => 'Pull Out',
            'balance' => ($client->balance ?? 0) + $unpaidTotal,
        ]);

        return redirect()->route('clients')
            ->with('success', "Pulled Out Successfully. Unpaid Months: {$monthsUnpaid}, Added: {$unpaidTotal}");

    } catch (\Exception $e) {

        return redirect()->back()
            ->with('error', $e->getMessage());
    }
}

public function restore($id)
{
    $client = Clients::with('plan')->findOrFail($id);

    $now = Carbon::now('Asia/Manila');
    $planPrice = $client->plan->price ?? 0;

    $lastBill = Bills::where('client_id', $client->client_id)
        ->orderBy('due_date', 'desc')
        ->first();

    $start = $lastBill
        ? Carbon::parse($lastBill->due_date)->addMonth()
        : Carbon::parse($client->date_registered);

    $dueDay = Carbon::parse($client->date_registered)->day;

    while ($start->lte($now)) {

        $dueDate = $start->copy()->day(
            min($dueDay, $start->daysInMonth)
        );

        Bills::firstOrCreate(
            [
                'client_id' => $client->client_id,
                'due_date' => $dueDate->toDateString(),
            ],
            [
                'billing_date' => $start->toDateString(),
                'amount' => $planPrice,

                // 🔥 IMPORTANT: RESTORE = NOT PAID
                'status' => 'Paid',

                // required field mo (DB constraint)
                'payment_date' => $now->toDateString(),
                'payment_method' => 'System',
                'reference_number' => null,
            ]
        );

        $start->addMonth();
    }

    $client->update([
        'date_archived' => null,
        'status' => 'Active',
        'balance' => 0,
        'reconnection_date' => $now->toDateString(),
    ]);

    return redirect()->route('clients.archived')
        ->with('success', 'Client Restored Successfully.');
}

    // 🔍 SEARCH
    public function search(Request $request)
    {
        $search = $request->input('search');

        $clients = Clients::whereNull('date_archived')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('fullname', 'like', "%{$search}%")
                      ->orWhere('contact_number', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->paginate(10);

        return view('dashboard.clients', compact('clients', 'search'));
    }

public function getBills($id)
{
    $client = Clients::with('plan')->findOrFail($id);
    $planAmount = $client->plan->price ?? 0;

    $records = Bills::where('client_id', $id)
        ->orderBy('due_date', 'asc')
        ->get();

    $grouped = $records->groupBy(function ($bill) {
        return date('Y-m', strtotime($bill->due_date));
    });

    $months = [];

    foreach ($grouped as $monthBills) {

        $first = $monthBills->first();
        $totalPaid = $monthBills->sum('amount');

        $months[] = [
            'due_date' => $first->due_date,
            'payment_date' => $first->payment_date,
            'amount_due' => $planAmount,
            'paid_amount' => $totalPaid,
            'balance' => $planAmount - $totalPaid,
            'status' => $first->status,
        ];
    }

    // 🔥 backward balance logic
    for ($i = count($months) - 1; $i >= 0; $i--) {

        if ($months[$i]['balance'] < 0) {

            $extra = abs($months[$i]['balance']);
            $months[$i]['balance'] = 0;

            for ($j = $i - 1; $j >= 0; $j--) {

                if ($months[$j]['balance'] > 0) {

                    if ($extra >= $months[$j]['balance']) {
                        $extra -= $months[$j]['balance'];
                        $months[$j]['balance'] = 0;
                    } else {
                        $months[$j]['balance'] -= $extra;
                        $extra = 0;
                    }
                }

                if ($extra == 0) break;
            }
        }
    }

    // clean negative
    foreach ($months as &$m) {
        if ($m['balance'] < 0) {
            $m['balance'] = 0;
        }
    }

    // ✅ IMPORTANT: latest first
    $months = array_reverse($months);

    return response()->json([
        'client' => $client->fullname,
        'bills' => $months
    ]);
}

public function generateSOA($id, Request $request)
{
    $client = Clients::with(['plan', 'area'])->findOrFail($id);

    $selectedMonth = $request->input('month');
    $selectedYear = $request->input('year');

    // =========================
    // DEFAULT MONTH HANDLING
    // =========================
    if (!$selectedMonth || !$selectedYear) {
        $latestBill = Bills::where('client_id', $id)
            ->orderBy('due_date', 'desc')
            ->first();

        if ($latestBill) {
            $dueDate = Carbon::parse($latestBill->due_date);
            $selectedMonth = $dueDate->month;
            $selectedYear = $dueDate->year;
        } else {
            $selectedMonth = Carbon::now()->month;
            $selectedYear = Carbon::now()->year;
        }
    }

    // =========================
    // MONTH RANGE
    // =========================
    $startDate = Carbon::create($selectedYear, $selectedMonth, 1);
    $endDate = $startDate->copy()->endOfMonth();

    // =========================
    // CURRENT BILL (SELECTED MONTH)
    // =========================
    $bill = Bills::where('client_id', $id)
        ->whereBetween('due_date', [$startDate, $endDate])
        ->first();

    $currentBill = $bill->amount ?? 0;

    // =========================
    // PREVIOUS BALANCE (UNPAID ONLY)
    // =========================
    $previousBalance = Bills::where('client_id', $id)
        ->where('due_date', '<', $startDate)
        ->where('status', '!=', 'Paid')
        ->sum('amount');

    // =========================
    // LAST PAYMENT (STRICT LAST MONTH ONLY)
    // =========================
    $lastMonthStart = $startDate->copy()->subMonth()->startOfMonth();
    $lastMonthEnd = $startDate->copy()->subMonth()->endOfMonth();

    $lastPayment = Bills::where('client_id', $id)
        ->where('status', 'Paid')
        ->whereBetween('due_date', [$lastMonthStart, $lastMonthEnd])
        ->orderBy('payment_date', 'desc')
        ->first();

    $lastPaymentAmount = $lastPayment->amount ?? 0;

    // =========================
    // ADVANCE PAYMENT (CUMULATIVE OVERPAY)
    // =========================
    $totalPaid = Bills::where('client_id', $id)
        ->where('status', 'Paid')
        ->sum('amount');

    $totalBilled = Bills::where('client_id', $id)
        ->sum('amount');

    $advancePayment = $totalPaid - $totalBilled;

    if ($advancePayment < 0) {
        $advancePayment = 0;
    }

    // =========================
    // AMOUNT DUE
    // =========================
    $amountDue = ($currentBill + $previousBalance) - $lastPaymentAmount - $advancePayment;

    if ($amountDue < 0) {
        $amountDue = 0;
    }

    // =========================
    // PERIOD COVERED
    // =========================
    $periodCovered = $startDate->format('d M Y') . ' – ' . $endDate->format('d M Y');

    // =========================
    // FINAL DATA
    // =========================
    $data = [
        'client' => $client,
        'periodCovered' => $periodCovered,
        'dueDate' => $endDate->copy()->addDays(12)->format('d M Y'),

        'currentBill' => number_format($currentBill, 2),
        'previousBill' => number_format($previousBalance, 2),
        'lastPayment' => number_format($lastPaymentAmount, 2),
        'advancePayment' => number_format($advancePayment, 2),

        'adjustment' => '0.00',
        'amountDue' => number_format($amountDue, 2),

        'accountNumber' => $client->client_id ?? 'MCCC2023-005232110',
        'planName' => $client->plan->plan_name ?? 'RESIDENTIAL PLAN',

        'selectedMonth' => $startDate->format('F Y'),
    ];

    $pdf = Pdf::loadView('pdf.statement_of_account', $data);
    $pdf->setPaper('A4', 'portrait');

    return $pdf->download("SOA_{$client->fullname}_{$selectedMonth}_{$selectedYear}.pdf");
}

public function getAvailableMonths($id)
{
    $bills = Bills::where('client_id', $id)
        ->orderBy('due_date', 'asc')
        ->get();

    $months = [];

    // =========================
    // ADD MONTHS FROM BILLS
    // =========================
    foreach ($bills as $bill) {
        $date = Carbon::parse($bill->due_date);
        $key = $date->format('Y-m');

        $months[$key] = $date->format('F Y');
    }

    // =========================
    // GET LATEST BILL (BASE)
    // =========================
    $latestBill = Bills::where('client_id', $id)
        ->orderBy('due_date', 'desc')
        ->first();

    $baseDate = $latestBill
        ? Carbon::parse($latestBill->due_date)
        : Carbon::now();

    // =========================
    // ADD +3 FUTURE MONTHS
    // =========================
    for ($i = 1; $i <= 3; $i++) {
        $future = $baseDate->copy()->addMonths($i);
        $key = $future->format('Y-m');

        if (!isset($months[$key])) {
            $months[$key] = $future->format('F Y');
        }
    }

    // =========================
    // SORT DESC (LATEST FIRST)
    // =========================
    krsort($months);

    return response()->json([
        'months' => $months
    ]);
}
}
