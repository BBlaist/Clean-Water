<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $donatedIds = auth()->check()
            ? auth()->user()->donations()
                ->whereNotNull('paid_at')
                ->pluck('projects_id')
                ->unique()
                ->all()
            : [];

        return view('projects', [
            'projects' => Project::all(),
            'donatedIds' => $donatedIds,
        ]);
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'location' => 'required|string|max:255',
        ]);

        $validated['image_path'] = 'images/projects-banner.webp';

        Project::query()->create($validated);

        return redirect()->route('projects')
            ->with('success', 'Project successfully created.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $project = Project::query()->findOrFail($id);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, string $id)
    {
        $project = Project::query()->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $oldImage = $project->image_path;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('projects', 'public');

            $validated['image_path'] = 'storage/' . $imagePath;
        }

        unset($validated['image']);

        $project->update($validated);

        if ($request->hasFile('image') && str_starts_with($oldImage ?? '', 'storage/projects/')) {
            Storage::disk('public')->delete(
                substr($oldImage, strlen('storage/'))
            );
        }

        return redirect()->route('projects')
            ->with('success', 'Project successfully updated.');
    }

    public function destroy(string $id)
    {
        $project = Project::query()->findOrFail($id);

        $imagePath = $project->image_path;

        $project->delete();

        if (str_starts_with($imagePath ?? '', 'storage/projects/')) {
            Storage::disk('public')->delete(
                substr($imagePath, strlen('storage/'))
            );
        }

        return redirect()->route('projects')
            ->with('success', 'Project successfully deleted.');
    }


}
