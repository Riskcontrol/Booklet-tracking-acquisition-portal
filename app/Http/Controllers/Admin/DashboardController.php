<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookletEntry;
use App\Models\University;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooklets    = BookletEntry::count();
        $totalUploaded    = BookletEntry::where('upload_status', 'uploaded')->count();
        $totalNotUploaded = BookletEntry::where('upload_status', 'not_uploaded')->count();
        $universities     = University::withCount('bookletEntries')->get();

        return view('admin.dashboard', compact(
            'totalBooklets',
            'totalUploaded',
            'totalNotUploaded',
            'universities'
        ));
    }
}