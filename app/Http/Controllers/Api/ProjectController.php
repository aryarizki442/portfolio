<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    public function index(Request $request)
{
    $search = $request->query('search');

    $query = Project::query();

    if ($search) {
        $query->where('name', 'like', "%{$search}%")
              ->orWhere('tools', 'like', "%{$search}%")
              ->orWhere('desc_one', 'like', "%{$search}%")
              ->orWhere('desc_two', 'like', "%{$search}%")
              ->orWhere('desc_three', 'like', "%{$search}%");
    }

    $projects = $query->paginate(5);

    return response()->json([
        'message' => 'Projects retrieved successfully',
        'data' => $projects
    ]);
}


  public function store(Request $request)
{
    $messages = [
        'name.required' => 'Please fill in the name first.',
        'name.string'   => 'Name must be text.',
        'name.max'      => 'Name cannot exceed 255 characters.',
        'url.url'       => 'Invalid URL format.',
        'image_one.required' => 'Please upload the first image.',
        'image_one.image' => 'The first file must be an image.',
        'image_one.mimes' => 'The first image must be a JPEG, PNG, JPG, or GIF file.',
        'image_one.max' => 'The first image cannot exceed 2MB.',
        'image_two.image' => 'The second file must be an image.',
        'image_two.mimes' => 'The second image must be a JPEG, PNG, JPG, or GIF file.',
        'image_two.max' => 'The second image cannot exceed 2MB.',
        'image_three.image' => 'The third file must be an image.',
        'image_three.mimes' => 'The third image must be a JPEG, PNG, JPG, or GIF file.',
        'image_three.max' => 'The third image cannot exceed 2MB.',
        'desc_one.required' => 'Please fill in the first description.',
        'tools.required' => 'Please fill in the tools used.',
        'tools.string'   => 'Tools must be text.',
        'tools.max'      => 'Tools cannot exceed 1000 characters.',
        'date.required' => 'Please select a date.',
        'date.date'     => 'Invalid date format.',
    ];

    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'url' => 'nullable|url',
        'date' => 'required|date',
        'image_one' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        'image_two' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'image_three' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'desc_one' => 'required|string',
        'desc_two' => 'nullable|string',
        'desc_three' => 'nullable|string',
        'tools' => 'required|string|max:1000',
    ], $messages);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    $data = $validator->validated();

    $imageFields = ['image_one', 'image_two', 'image_three'];

    foreach ($imageFields as $imageField) {
        if ($request->hasFile($imageField)) {
            $path = $request->file($imageField)->store('projects', 'public');
            $data[$imageField] = $path;
        } else {
            if ($imageField !== 'image_one') {
                $data[$imageField] = null;
            }
        }
    }

    $data['collected'] = 0;

    $project = Project::create($data);

    return response()->json([
        'message' => 'Project successfully added',
        'data' => $project
    ], 201);
}


    public function show($id)
{
    $project = Project::find($id);
    if (!$project) {
        return response()->json(['message' => 'Project not found'], 404);
    }
    return response()->json([
        'message' => 'Project details successfully retrieved',
        'data' => $project
    ]);
}

  public function update(Request $request, $id)
{
    $project = Project::find($id);
    if (!$project) {
        return response()->json(['message' => 'Project not found'], 404);
    }

    $messages = [
        'name.required' => 'Please fill in the name first.',
        'name.string'   => 'Name must be text.',
        'name.max'      => 'Name cannot exceed 255 characters.',
        'url.url'       => 'Invalid URL format.',
        'image_one.image' => 'The first file must be an image.',
        'image_one.mimes' => 'The first image must be a JPEG, PNG, JPG, or GIF file.',
        'image_one.max' => 'The first image cannot exceed 2MB.',
        'image_two.image' => 'The second file must be an image.',
        'image_two.mimes' => 'The second image must be a JPEG, PNG, JPG, or GIF file.',
        'image_two.max' => 'The second image cannot exceed 2MB.',
        'image_three.image' => 'The third file must be an image.',
        'image_three.mimes' => 'The third image must be a JPEG, PNG, JPG, or GIF file.',
        'image_three.max' => 'The third image cannot exceed 2MB.',
        'desc_one.required' => 'Please fill in the first description.',
        'tools.required' => 'Please fill in the tools used.',
        'tools.string'   => 'Tools must be text.',
        'tools.max'      => 'Tools cannot exceed 1000 characters.',
        'date.required' => 'Please select a date.',
        'date.date'     => 'Invalid date format.',
    ];

    $validator = Validator::make($request->all(), [
        'name' => 'sometimes|required|string|max:255',
        'url' => 'nullable|url',
        'date' => 'sometimes|required|date',
        'image_one' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
        'image_two' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'image_three' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'desc_one' => 'sometimes|required|string',
        'desc_two' => 'nullable|string',
        'desc_three' => 'nullable|string',
        'tools' => 'sometimes|required|string|max:1000',
    ], $messages);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    $data = $validator->validated();

    // Handle image uploads
    $imageFields = ['image_one', 'image_two', 'image_three'];

    foreach ($imageFields as $imageField) {
        if ($request->hasFile($imageField)) {
            // Delete old image if exists
            if ($project->$imageField) {
                Storage::disk('public')->delete($project->$imageField);
            }

            $path = $request->file($imageField)->store('projects', 'public');
            $data[$imageField] = $path;
        } else {
            // Jika field image dikirim sebagai null (ingin menghapus gambar yang ada)
            if ($request->has($imageField) && $request->input($imageField) === null) {
                // Delete old image if exists
                if ($project->$imageField) {
                    Storage::disk('public')->delete($project->$imageField);
                }
                $data[$imageField] = null;
            } else {
                // Pertahankan gambar yang sudah ada
                unset($data[$imageField]);
            }
        }
    }

    $project->update($data);
    $project->refresh();

    return response()->json([
        'message' => 'Project successfully updated',
        'data' => $project
    ]);
}

   public function destroy($id)
{
    $project = Project::find($id);
    if (!$project) {
        return response()->json(['message' => 'Project not found'], 404);
    }

    // Delete all associated images
    $imageFields = ['image_one', 'image_two', 'image_three'];
    foreach ($imageFields as $imageField) {
        if ($project->$imageField) {
            Storage::disk('public')->delete($project->$imageField);
        }
    }

    $project->delete();

    return response()->json(['message' => 'Project successfully deleted']);
}
    public function viewProject()
    {
        $projects = Project::latest()->get();

        return view('backend.projects.index', compact('projects'));
    }


}
