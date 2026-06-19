<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\BookletEntry;
use App\Models\University;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooklets    = BookletEntry::where('created_by', auth()->id())->count();
        $totalUploaded    = BookletEntry::where('created_by', auth()->id())->where('upload_status', 'uploaded')->count();
        $totalNotUploaded = BookletEntry::where('created_by', auth()->id())->where('upload_status', 'not_uploaded')->count();
        $universities     = University::withCount('bookletEntries')->get();
        $recentBooklets   = BookletEntry::with(['university', 'vendor'])
                            ->where('created_by', auth()->id())
                            ->latest()
                            ->take(5)
                            ->get();

        return view('staff.dashboard', compact(
            'totalBooklets',
            'totalUploaded',
            'totalNotUploaded',
            'universities',
            'recentBooklets'
        ));
    }
}