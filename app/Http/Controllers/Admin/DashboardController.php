<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookletEntry;
use App\Models\University;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooklets    = BookletEntry::count();
        $totalUploaded    = BookletEntry::where('upload_status', 'uploaded')->count();
        $totalNotUploaded = BookletEntry::where('upload_status', 'not_uploaded')->count();
        $universities     = University::withCount('bookletEntries')->get();

        $pendingPayments  = Payment::with(['bookletEntry.university', 'requestedBy'])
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
}