<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Startup;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StartupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $startups = Startup::with('studyProgram')->latest()->paginate(10);

        return view('admin.startups.index', compact('startups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $studyPrograms = StudyProgram::all();

        return view('admin.startups.create', compact('studyPrograms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
            'study_program_id' => 'nullable|exists:study_programs,id',
            'status' => 'required|string|max:50',
            'founded_at' => 'nullable|date',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('startups', 'public');
        }

        $validated['slug'] = Str::slug($validated['name']);

        Startup::create($validated);

        return redirect()->route('admin.startups.index')
            ->with('success', 'Startup berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Startup $startup)
    {
        $studyPrograms = StudyProgram::all();

        return view('admin.startups.edit', compact('startup', 'studyPrograms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Startup $startup)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
            'study_program_id' => 'nullable|exists:study_programs,id',
            'status' => 'required|string|max:50',
            'founded_at' => 'nullable|date',
        ]);

        if ($request->hasFile('logo')) {
            if ($startup->logo) {
                Storage::disk('public')->delete($startup->logo);
            }
            $validated['logo'] = $request->file('logo')->store('startups', 'public');
        }

        $validated['slug'] = Str::slug($validated['name']);

        $startup->update($validated);

        return redirect()->route('admin.startups.index')
            ->with('success', 'Startup berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Startup $startup)
    {
        if ($startup->logo) {
            Storage::disk('public')->delete($startup->logo);
        }

        $startup->delete();

        return redirect()->route('admin.startups.index')
            ->with('success', 'Startup berhasil dihapus.');
    }
}
