<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\VendorContact;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::withCount('contacts')->latest()->paginate(20);
        return view('staff.vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('staff.vendors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
            'phone'  => 'required|string|max:20',
            'email'  => 'required|email',
        ]);

        $vendor = Vendor::create($request->only('name', 'status'));

        VendorContact::create([
            'vendor_id' => $vendor->id,
            'phone'     => $request->phone,
            'email'     => $request->email,
        ]);

        return redirect()->route('staff.vendors.index')->with('success', 'Vendor added successfully.');
    }

    public function show(Vendor $vendor)
    {
        $vendor->load('contacts');
        return view('staff.vendors.show', compact('vendor'));
    }

    public function addContact(Request $request, Vendor $vendor)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
            'email' => 'required|email',
        ]);

        VendorContact::create([
            'vendor_id' => $vendor->id,
            'phone'     => $request->phone,
            'email'     => $request->email,
        ]);

        return back()->with('success', 'Contact added successfully.');
    }
}