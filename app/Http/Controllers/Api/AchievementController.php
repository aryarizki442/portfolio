<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class AchievementController extends Controller
{
    public function index(Request $request)
{
    $search = $request->query('search');

    $query = Achievement::query();

    if ($search) {
        $query->where('name', 'like', "%{$search}%")
              ->orWhere('date', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('tags', 'like', "%{$search}%");
    }

    $achievements = $query->paginate(5);

    return response()->json([
        'message' => 'List of achievements successfully retrieved',
        'data' => $achievements
    ]);
}


    public function store(Request $request)
{
    $messages = [
        'name.required' => 'Silahkan isi nama terlebih dahulu.',
        'name.string'   => 'Nama harus berupa teks.',
        'name.max'      => 'Nama tidak boleh lebih dari 255 karakter.',
        'date.required' => 'Silahkan isi tanggal terlebih dahulu.',
        'image.nullable' => 'Silahkan unggah gambar.',
        'description.required' => 'Silahkan isi deskripsi terlebih dahulu.',
        'tags.required' => 'Silahkan isi tag terlebih dahulu.',
    ];

    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'date' => 'required|date',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'description' => 'required|string',
        'tags' => 'required|string',
    ], $messages);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validasi gagal',
            'errors' => $validator->errors()
        ], 422);
    }

    $data = $validator->validated();

   foreach (['image'] as $imageField) {
        $path = $request->file($imageField)->store('achievements', 'public');
        $data[$imageField] = $path;

    }

    $data['collected'] = 0;

    $achievement = Achievement::create($data);

    return response()->json([
        'message' => 'Achievement added successfully',
        'data' => $achievement
    ], 201);
}


    public function show($id)
    {
        $achievement = Achievement::find($id);
        if (!$achievement) {
            return response()->json(['message' => 'Achievement Not Found'], 404);
        }
        return response()->json([
            'message' => 'Detail achievement retrieved successfully',
            'data' => $achievement
        ]);
    }

    public function update(Request $request, $id)
{
    $achievement = Achievement::find($id);
    if (!$achievement) {
        return response()->json(['message' => 'Achievement Not Found'], 404);
    }

    $messages = [
        'name.required' => 'Silahkan isi nama terlebih dahulu.',
        'name.string'   => 'Nama harus berupa teks.',
        'name.max'      => 'Nama tidak boleh lebih dari 255 karakter.',
        'date.required' => 'Silahkan isi tanggal terlebih dahulu.',
        'image.image'   => 'Gambar harus berupa file gambar.',
        'description.required' => 'Silahkan isi deskripsi terlebih dahulu.',
        'tags.required' => 'Silahkan isi tag terlebih dahulu.',
    ];

    $validator = Validator::make($request->all(), [
        'name' => 'sometimes|required|string|max:255',
        'date' => 'sometimes|required|date',
        'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
        'description' => 'sometimes|required|string',
        'tags' => 'sometimes|required|string',
    ], $messages);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation Failed',
            'errors' => $validator->errors()
        ], 422);
    }

    $data = $validator->validated();

    if ($request->hasFile('image')) {
        if ($achievement->image) {
            Storage::disk('public')->delete($achievement->image);
        }

        $path = $request->file('image')->store('achievements', 'public');
        $data['image'] = $path;
    }

    $achievement->update($data);
    $achievement->refresh();

    return response()->json([
        'message' => 'Achievement updated successfully',
        'data' => $achievement
    ]);
}



    public function destroy($id)
    {
        $achievements = Achievement::find($id);
        if (!$achievements) {
            return response()->json(['message' => 'Achievement not found'], 404);
        }

        $achievements->delete();

        return response()->json(['message' => 'Achievement deleted successfully']);
    }
    public function viewAchievement()
    {
        $achievements = Achievement::latest()->get();

        return view('backend.achievements.index', compact('achievements'));
    }


}
