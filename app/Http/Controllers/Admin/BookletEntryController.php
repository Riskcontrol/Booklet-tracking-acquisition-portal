<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookletEntry;
use App\Models\University;
use App\Models\Vendor;
use App\Models\Payment;
use App\Models\AuditLog;
use App\Mail\PaymentApproved;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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
        $years         = range(1970, date('Y'));

        return view('admin.booklets.index', compact('booklets', 'universities', 'years'));
    }

    public function create()
    {
        $universities = University::all();
        $vendors      = Vendor::where('status', 'active')->get();
        $years        = range(1970, date('Y'));

        return view('admin.booklets.create', compact('universities', 'vendors', 'years'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'university_id'    => 'required|exists:universities,id',
            'session'          => 'required|string',
            'session_year'     => 'required|integer|min:1970|max:' . date('Y'),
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
        $universities = University::orderBy('category')->orderBy('name')->get();

        $startYear = 1970;
        $endYear   = (int) date('Y');
        $sessions  = [];
        for ($y = $startYear; $y <= $endYear; $y++) {
            $sessions[] = (string) $y;
            $sessions[] = $y . '/' . ($y + 1);
        }

        $entries = BookletEntry::where('upload_status', 'uploaded')
            ->get(['university_id', 'session', 'booklet_link']);

        $map = [];
        foreach ($entries as $entry) {
            $map[$entry->university_id][$entry->session] = $entry->booklet_link;
        }

        return view('admin.booklets.matrix', compact('universities', 'sessions', 'map'));
    }

    public function show(BookletEntry $bookletEntry)
    {
        $bookletEntry->load(['university', 'vendor.contacts', 'payment', 'createdBy']);
        return view('admin.booklets.show', compact('bookletEntry'));
    }

    public function edit(BookletEntry $bookletEntry)
    {
        // Lock editing if paid
        if ($bookletEntry->payment?->status === 'paid') {
            return redirect()->route('admin.booklets.show', $bookletEntry)
                ->with('error', 'This entry cannot be edited because payment has been confirmed.');
        }

        $universities = University::all();
        $vendors      = Vendor::all();
        $years        = range(1970, date('Y'));
        $bookletEntry->load('payment');

        return view('admin.booklets.edit', compact('bookletEntry', 'universities', 'vendors', 'years'));
    }

    public function update(Request $request, BookletEntry $bookletEntry)
    {
        // Lock editing if paid
        if ($bookletEntry->payment?->status === 'paid') {
            return redirect()->route('admin.booklets.show', $bookletEntry)
                ->with('error', 'This entry cannot be edited because payment has been confirmed.');
        }

        $request->validate([
            'university_id'  => 'required|exists:universities,id',
            'session'        => 'required|string',
            'session_year'   => 'required|integer|min:1970|max:' . date('Y'),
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
            'changes'      => ['status' => 'paid', 'timestamp' => now()->toDateTimeString()],
            'performed_at' => now(),
        ]);

        // Email the staff who requested payment
        $bookletEntry->load(['university', 'vendor', 'payment.requestedBy']);
        $staffEmail = $bookletEntry->payment->requestedBy?->email;
        if ($staffEmail) {
            Mail::to($staffEmail)->send(new PaymentApproved($bookletEntry, 'approved'));
        }

        return back()->with('success', 'Payment marked as paid and staff notified.');
    }

    public function revertPaid(BookletEntry $bookletEntry)
    {
        $payment = $bookletEntry->payment;

        if (!$payment) {
            return back()->with('error', 'No payment record found for this entry.');
        }

        $staffEmail = $bookletEntry->payment->requestedBy?->email;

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
            'changes'      => ['status' => 'reverted_to_pending', 'timestamp' => now()->toDateTimeString()],
            'performed_at' => now(),
        ]);

        // Email the staff who requested payment
        $bookletEntry->load(['university', 'vendor']);
        if ($staffEmail) {
            Mail::to($staffEmail)->send(new PaymentApproved($bookletEntry, 'reverted'));
        }

        return back()->with('success', 'Payment reverted to pending and staff notified.');
    }
}