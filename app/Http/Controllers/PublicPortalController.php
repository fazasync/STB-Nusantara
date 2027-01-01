<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\IncubationProgram;
use App\Models\News;
use App\Models\Product;
use App\Models\StudyProgram;
use App\Models\Startup;

class PublicPortalController extends Controller
{
    /**
     * Show the public home page.
     */
    public function index()
    {
        $studyPrograms = StudyProgram::with('startups')->latest()->get();
        $startups = Startup::with('studyProgram')->latest()->take(6)->get();
        $products = Product::with('startup')->latest()->take(6)->get();
        $incubationPrograms = IncubationProgram::latest()->get();
        $news = News::published()->latest()->take(4)->get();
        $announcements = Announcement::published()->latest()->take(4)->get();
        $facilities = Facility::latest()->get();

        return view('welcome', compact(
            'studyPrograms',
            'startups',
            'products',
            'incubationPrograms',
            'news',
            'announcements',
            'facilities'
        ));
    }

    public function pkkmbRegistration()
    {
        return view('pkkmb-registration');
    }

    public function pkkmbRegister(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|unique:pkkmb_registrations,nim',
            'study_program' => 'required|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
        ]);

        \App\Models\PkkmbRegistration::create($validated);

        return back()->with('success', 'Pendaftaran PKKMB 2027 berhasil diterima.');
    }

    /**
     * Show study programs.
     */
    public function programs()
    {
        $studyPrograms = StudyProgram::with('startups')->latest()->get();

        return view('programs.index', compact('studyPrograms'));
    }

    /**
     * Show all startups directory.
     */
    public function startups()
    {
        $startups = Startup::with('studyProgram')->latest()->get();

        return view('startups.index', compact('startups'));
    }

    /**
     * Show a single startup detail.
     */
    public function startup(Startup $startup)
    {
        $startup->load('studyProgram', 'products');

        return view('startups.show', compact('startup'));
    }

    /**
     * Show all products.
     */
    public function products()
    {
        $products = Product::with('startup')->latest()->get();

        return view('products.index', compact('products'));
    }

    /**
     * Show incubation programs.
     */
    public function incubation()
    {
        $programs = IncubationProgram::latest()->get();

        return view('incubation.index', compact('programs'));
    }

    /**
     * Show all news.
     */
    public function news()
    {
        $news = News::published()->latest()->get();

        return view('news.index', compact('news'));
    }

    /**
     * Show all announcements.
     */
    public function announcements()
    {
        $announcements = Announcement::published()->latest()->get();

        return view('announcements.index', compact('announcements'));
    }

    /**
     * Show all facilities.
     */
    public function facilities()
    {
        $facilities = Facility::latest()->get();

        return view('facilities.index', compact('facilities'));
    }
}
