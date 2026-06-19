<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\University;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['bookletEntry.university', 'confirmedBy']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('month')) {
            $query->whereMonth('payment_date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('payment_date', $request->year);
        }
        if ($request->filled('university_id')) {
            $query->whereHas('bookletEntry', fn($q) => $q->where('university_id', $request->university_id));
        }

        $payments     = $query->latest()->paginate(20);
        $universities = University::all();
        $years        = range(2000, date('Y'));

        return view('admin.payments.index', compact('payments', 'universities', 'years'));
    }

    public function markPaid(Request $request, Payment $payment)
    {
        if ($payment->status === 'paid') {
            return back()->with('error', 'This payment has already been marked as paid and cannot be changed.');
        }

        $request->validate([
            'amount'           => 'required|numeric|min:0',
            'reference_number' => 'nullable|string|max:255',
        ]);

        $payment->update([
            'status'           => 'paid',
            'amount'           => $request->amount,
            'reference_number' => $request->reference_number,
            'payment_date'     => now(),
            'confirmed_by'     => auth()->id(),
        ]);

        AuditLog::create([
            'user_id'      => auth()->id(),
            'action'       => 'marked_paid',
            'model_type'   => 'Payment',
            'model_id'     => $payment->id,
            'changes'      => ['status' => 'paid', 'amount' => $request->amount],
            'performed_at' => now(),
        ]);

        return back()->with('success', 'Payment marked as paid successfully.');
    }
}