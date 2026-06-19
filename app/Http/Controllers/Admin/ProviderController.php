<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    public function index()
    {
        $providers = Provider::withCount('bookletEntries')->latest()->paginate(20);
        return view('admin.providers.index', compact('providers'));
    }

    public function create()
    {
        return view('admin.providers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'details' => 'nullable|string',
        ]);

        Provider::create($request->only('name', 'details'));

        return redirect()->route('admin.providers.index')->with('success', 'Provider added successfully.');
    }

    public function show(Provider $provider)
    {
        $provider->load('bookletEntries.university');
        return view('admin.providers.show', compact('provider'));
    }

    public function edit(Provider $provider)
    {
        return view('admin.providers.edit', compact('provider'));
    }

    public function update(Request $request, Provider $provider)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'details' => 'nullable|string',
        ]);

        $provider->update($request->only('name', 'details'));

        return redirect()->route('admin.providers.index')->with('success', 'Provider updated successfully.');
    }

    public function destroy(Provider $provider)
    {
        $provider->delete();
        return redirect()->route('admin.providers.index')->with('success', 'Provider deleted successfully.');
    }
}