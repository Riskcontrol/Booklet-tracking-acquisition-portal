<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookletEntry;
use App\Models\University;
use App\Models\Vendor;
use App\Models\Payment;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class BookletEntryController extends Controller
{
    public function index(Request $request)
    {
        $query = BookletEntry::with(['university', 'vendor', 'payment']);

        if ($request->filled('university_id')) {
            $query->where('university_id', $request->university_id);
        }
        if ($request->filled('session_year')) {
            $query->where('session_year', $request->session_year);
        }
        if ($request->filled('month')) {
            $query->whereMonth('date_acquired', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('date_acquired', $request->year);
        }
        if ($request->filled('upload_status')) {
            $query->where('upload_status', $request->upload_status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('university', fn($q) => $q->where('name', 'like', "%$search%"))
                  ->orWhereHas('vendor', fn($q) => $q->where('name', 'like', "%$search%"))
                  ->orWhere('session', 'like', "%$search%");
        }

        $booklets      = $query->latest()->paginate(20);
        $universities  = University::all();
        $years         = range(2000, date('Y'));

        return view('admin.booklets.index', compact('booklets', 'universities', 'years'));
    }

    public function create()
    {
        $universities = University::all();
        $vendors      = Vendor::where('status', 'active')->get();
        $years        = range(2000, date('Y'));
        $convocations = range(1, 50);

        return view('admin.booklets.create', compact('universities', 'vendors', 'years', 'convocations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'university_id'    => 'required|exists:universities,id',
            'session'          => 'required|string',
            'session_year'     => 'required|integer|min:2000|max:' . date('Y'),
            'convocation'      => 'nullable|string',
            'degree_level'     => 'nullable|in:undergraduate,postgraduate,both',
            'booklet_link'     => 'nullable|url',
            'vendor_id'        => 'required|exists:vendors,id',
            'upload_status'    => 'required|in:uploaded,not_uploaded',
            'date_acquired'    => 'nullable|date',
            'remarks'          => 'nullable|string',
        ]);

        $data = $request->all();
        $data['created_by'] = auth()->id();

        $booklet = BookletEntry::create($data);

        Payment::create([
            'booklet_entry_id' => $booklet->id,
            'status'           => 'not_requested',
        ]);

        AuditLog::create([
            'user_id'      => auth()->id(),
            'action'       => 'created',
            'model_type'   => 'BookletEntry',
            'model_id'     => $booklet->id,
            'changes'      => ['after' => $booklet->toArray()],
            'performed_at' => now(),
        ]);

        return redirect()->route('admin.booklets.index')->with('success', 'Booklet entry added successfully.');
    }

    public function matrix()
    {
        $universities = University::orderBy('zone')->orderBy('category')->orderBy('name')->get();

        $startYear = 2000;
        $endYear   = (int) date('Y');
        $sessions  = [];
        for ($y = $startYear; $y <= $endYear; $y++) {
            $sessions[] = $y . '/' . ($y + 1);
        }

        $entries = BookletEntry::where('upload_status', 'uploaded')
            ->get(['university_id', 'session', 'booklet_link']);

        $map = [];
        foreach ($entries as $entry) {
            $map[$entry->university_id][$entry->session] = $entry->booklet_link;
        }

        $grouped = $universities->groupBy(['zone', 'category']);

        return view('admin.booklets.matrix', compact('grouped', 'sessions', 'map'));
    }

    public function show(BookletEntry $bookletEntry)
    {
        $bookletEntry->load(['university', 'vendor.contacts', 'payment', 'createdBy']);
        return view('admin.booklets.show', compact('bookletEntry'));
    }

    public function edit(BookletEntry $bookletEntry)
    {
        $universities = University::all();
        $vendors      = Vendor::all();
        $years        = range(2000, date('Y'));
        $convocations = range(1, 50);
        $bookletEntry->load('payment');

        return view('admin.booklets.edit', compact('bookletEntry', 'universities', 'vendors', 'years', 'convocations'));
    }

    public function update(Request $request, BookletEntry $bookletEntry)
    {
        $request->validate([
            'university_id'  => 'required|exists:universities,id',
            'session'        => 'required|string',
            'session_year'   => 'required|integer|min:2000|max:' . date('Y'),
            'convocation'    => 'nullable|string',
            'degree_level'   => 'nullable|in:undergraduate,postgraduate,both',
            'booklet_link'   => 'nullable|url',
            'vendor_id'      => 'required|exists:vendors,id',
            'upload_status'  => 'required|in:uploaded,not_uploaded',
            'date_acquired'  => 'nullable|date',
            'remarks'        => 'nullable|string',
        ]);

        $data = $request->all();
        $data['updated_by'] = auth()->id();

        $old = $bookletEntry->toArray();
        $bookletEntry->update($data);

        AuditLog::create([
            'user_id'      => auth()->id(),
            'action'       => 'updated',
            'model_type'   => 'BookletEntry',
            'model_id'     => $bookletEntry->id,
            'changes'      => ['before' => $old, 'after' => $bookletEntry->toArray()],
            'performed_at' => now(),
        ]);

        return redirect()->route('admin.booklets.index')->with('success', 'Booklet entry updated successfully.');
    }

    public function markPaid(BookletEntry $bookletEntry)
    {
        $payment = $bookletEntry->payment;

        if (!$payment) {
            return back()->with('error', 'No payment record found for this entry.');
        }

        $payment->update([
            'status'  => 'paid',
            'paid_by' => auth()->id(),
            'paid_at' => now(),
        ]);

        AuditLog::create([
            'user_id'      => auth()->id(),
            'action'       => 'marked_paid',
            'model_type'   => 'Payment',
            'model_id'     => $payment->id,
            'changes'      => ['status' => 'paid'],
            'performed_at' => now(),
        ]);

        return back()->with('success', 'Payment marked as paid.');
    }

    public function revertPaid(BookletEntry $bookletEntry)
    {
        $payment = $bookletEntry->payment;

        if (!$payment) {
            return back()->with('error', 'No payment record found for this entry.');
        }

        $payment->update([
            'status'  => 'pending',
            'paid_by' => null,
            'paid_at' => null,
        ]);

        AuditLog::create([
            'user_id'      => auth()->id(),
            'action'       => 'reverted_payment',
            'model_type'   => 'Payment',
            'model_id'     => $payment->id,
            'changes'      => ['status' => 'pending'],
            'performed_at' => now(),
        ]);

        return back()->with('success', 'Payment reverted to pending.');
    }
}