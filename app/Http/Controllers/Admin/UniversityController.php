<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\University;
use Illuminate\Http\Request;

class UniversityController extends Controller
{
    public function index()
    {
        $universities = University::withCount('bookletEntries')->latest()->paginate(20);
        return view('admin.universities.index', compact('universities'));
    }

    public function create()
    {
        return view('admin.universities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|unique:universities,name',
            'abbreviation' => 'nullable|string|max:20',
        ]);

        University::create($request->only('name', 'abbreviation'));

        return redirect()->route('admin.universities.index')->with('success', 'University added successfully.');
    }

    public function edit(University $university)
    {
        return view('admin.universities.edit', compact('university'));
    }

    public function update(Request $request, University $university)
    {
        $request->validate([
            'name'         => 'required|string|unique:universities,name,' . $university->id,
            'abbreviation' => 'nullable|string|max:20',
        ]);

        $university->update($request->only('name', 'abbreviation'));

        return redirect()->route('admin.universities.index')->with('success', 'University updated successfully.');
    }

    public function destroy(University $university)
    {
        $university->delete();
        return redirect()->route('admin.universities.index')->with('success', 'University deleted successfully.');
    }

    public function show(University $university)
    {
        $university->load('bookletEntries');
        return view('admin.universities.show', compact('university'));
    }
}