<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $query = Project::query();
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }
        if ($status) {
            $query->where('status', $status);
        }
        $projects = $query->latest()->paginate(10)->withQueryString();
        return view('admin.projects.index', compact('projects', 'search', 'status'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:pending,on progress,done',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('project_images', 'public');
        }
        Project::create([
            'name' => $request->name,
            'status' => $request->status,
            'image' => $path,
        ]);
        // PERBAIKAN DI SINI
        return redirect()->route('admin.projects.index')->with('success', 'Proyek berhasil dibuat.');
    }

    public function show(Project $project)
    {
        $project->load(['workflows', 'documents']); 
        return view('admin.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:pending,on progress,done',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        $path = $project->image;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('project_images', 'public');
        }
        $project->update([
            'name' => $request->name,
            'status' => $request->status,
            'image' => $path,
        ]);
        // PERBAIKAN DI SINI
        return redirect()->route('admin.projects.index')->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        // PERBAIKAN DI SINI
        return redirect()->route('admin.projects.index')->with('success', 'Proyek berhasil dihapus.');
    }
}