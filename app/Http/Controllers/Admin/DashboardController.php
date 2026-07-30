<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BookletEntry;
use App\Models\Payment;
use App\Models\University;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooklets = BookletEntry::count();
        $totalUploaded = BookletEntry::where('upload_status', 'uploaded')->count();
        $totalNotUploaded = BookletEntry::where('upload_status', 'not_uploaded')->count();

        $universities = University::withCount('bookletEntries')->get();

        $pendingPayments = Payment::with(['bookletEntry.university', 'requestedBy'])
            ->where('status', 'pending')
            ->latest('requested_at')
            ->get();

        return view('admin.dashboard', compact(
            'totalBooklets',
            'totalUploaded',
            'totalNotUploaded',
            'universities',
            'pendingPayments'
        ));
    }

    public function auditLogs()
    {
        $logs = AuditLog::with('user')
            ->latest('performed_at')
            ->paginate(50);

        return view('admin.audit-logs', compact('logs'));
    }

    public function paymentHistory(Request $request)
    {
        $query = Payment::with([
                'bookletEntry.university',
                'requestedBy',
                'paidBy'
            ])
            ->where('status', 'paid');

        if ($request->filled('university_id')) {
            $query->whereHas('bookletEntry', function ($q) use ($request) {
                $q->where('university_id', $request->university_id);
            });
        }

        if ($request->filled('month')) {
            $query->whereMonth('paid_at', $request->month);
        }

        if ($request->filled('year')) {
            $query->whereYear('paid_at', $request->year);
        }

        $payments = $query->latest('paid_at')->paginate(20);
        $universities = University::all();
        $years = range(1970, date('Y'));

        return view('admin.payment-history', compact(
            'payments',
            'universities',
            'years'
        ));
    }
}