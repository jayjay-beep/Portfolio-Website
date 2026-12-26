<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function home(): View
    {
        $projects = Project::orderBy('sort_order')->limit(3)->get();
        return view('pages.home', compact('projects'));
    }

    public function work(): View
    {
        $projects = Project::orderBy('sort_order')->orderByDesc('created_at')->get();
        $categories = $projects->pluck('category')->unique()->values();
        return view('pages.work', compact('projects', 'categories'));
    }

    public function show(Project $project): View
    {
        return view('pages.project', compact('project'));
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'project_type' => ['nullable', 'string', 'max:100'],
            'budget' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'website' => ['nullable', 'size:0'],
        ]);

        unset($validated['website']);
        ContactMessage::create($validated);

        return redirect()->route('contact')->with('success', 'Message received. Thank you! Ajay will be in touch soon.');
    }
}
