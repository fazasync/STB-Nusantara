<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IncubationProgram;
use Illuminate\Http\Request;

class IncubationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $incubations = IncubationProgram::latest()->paginate(10);

        return view('admin.incubation.index', compact('incubations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.incubation.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'mentor' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'status' => 'required|string|max:50',
        ]);

        IncubationProgram::create($validated);

        return redirect()->route('admin.incubation.index')
            ->with('success', 'Program inkubasi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IncubationProgram $program)
    {
        return view('admin.incubation.edit', compact('program'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, IncubationProgram $program)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'mentor' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'status' => 'required|string|max:50',
        ]);

        $program->update($validated);

        return redirect()->route('admin.incubation.index')
            ->with('success', 'Program inkubasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IncubationProgram $program)
    {
        $program->delete();

        return redirect()->route('admin.incubation.index')
            ->with('success', 'Program inkubasi berhasil dihapus.');
    }
}
