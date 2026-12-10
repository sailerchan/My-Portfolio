<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('manage/Projects', [
            'projects' => Project::query()->latest()->get(),
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image'] = $this->storeProjectImage($request->file('image'));
        }
        Project::query()->create($data);

        return back()->with('success', 'Project added to your portfolio.');
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $previousImage = $project->image;
            $data['image'] = $this->storeProjectImage($request->file('image'));
            $project->update($data);
            $this->deleteUploadedImage($previousImage);
        } else {
            unset($data['image']);
            $project->update($data);
        }

        return back()->with('success', 'Project details saved.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->deleteUploadedImage($project->image);
        $project->delete();

        return back()->with('success', 'Project removed from your portfolio.');
    }

    private function deleteUploadedImage(?string $path): void
    {
        if ($path !== null && str_starts_with($path, 'images/projects/')) {
            File::delete(public_path($path));
        }
    }

    private function storeProjectImage(UploadedFile $image): string
    {
        $directory = public_path('images/projects');
        File::ensureDirectoryExists($directory);
        $filename = Str::uuid().'.'.$image->extension();
        $image->move($directory, $filename);

        return 'images/projects/'.$filename;
    }
}
