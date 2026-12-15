<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Project::query();

        if ($user !== null) {
            $query->withExists([
                'donation as has_donated' => fn ($donations) => $donations
                    ->whereBelongsTo($user, 'user')
                    ->whereNotNull('paid_at'),
            ]);
        }

        return view('projects', [
            'projects' => $query->get(),
            'guestProjects' => $user === null ? $request->session()->get('guest_donated_projects', []) : [],
        ]);
    }

    public function create()
    {
        Gate::authorize('create', Project::class);

        return view('projects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Project::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $imagePath = $validated['image']->store('projects', 'public');

        if ($imagePath === false) {
            throw ValidationException::withMessages([
                'image' => 'The project image could not be saved. Please try again.',
            ]);
        }

        unset($validated['image']);
        $validated['image_path'] = 'storage/'.$imagePath;

        try {
            Project::query()->create($validated);
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($imagePath);

            throw $exception;
        }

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

        Gate::authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, string $id)
    {
        $project = Project::query()->findOrFail($id);

        Gate::authorize('update', $project);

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

            $validated['image_path'] = 'storage/'.$imagePath;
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

        Gate::authorize('delete', $project);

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
