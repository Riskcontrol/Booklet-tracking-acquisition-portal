<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\VendorContact;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::withCount('contacts')->latest()->paginate(20);
        return view('admin.vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('admin.vendors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'status'  => 'required|in:active,inactive',
            'phone'   => 'required|string|max:20',
            'email'   => 'required|email',
        ]);

        $vendor = Vendor::create($request->only('name', 'status'));

        VendorContact::create([
            'vendor_id' => $vendor->id,
            'phone'     => $request->phone,
            'email'     => $request->email,
        ]);

        return redirect()->route('admin.vendors.index')->with('success', 'Vendor added successfully.');
    }

    public function show(Vendor $vendor)
    {
        $vendor->load('contacts');
        return view('admin.vendors.show', compact('vendor'));
    }

    public function edit(Vendor $vendor)
    {
        return view('admin.vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $vendor->update($request->only('name', 'status'));

        return redirect()->route('admin.vendors.index')->with('success', 'Vendor updated successfully.');
    }

    public function destroy(Vendor $vendor)
    {
        $vendor->delete();
        return redirect()->route('admin.vendors.index')->with('success', 'Vendor deleted successfully.');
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