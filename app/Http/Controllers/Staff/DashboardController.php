<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\BookletEntry;
use App\Models\University;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUploaded    = BookletEntry::where('upload_status', 'uploaded')->count();
        $universities     = University::withCount('bookletEntries')->get();
        $recentBooklets   = BookletEntry::with(['university', 'vendor', 'payment'])
                            ->latest()
                            ->take(5)
                            ->get();

        return view('staff.dashboard', compact(
            'totalUploaded',
            'universities',
            'recentBooklets'
        ));
    }
}