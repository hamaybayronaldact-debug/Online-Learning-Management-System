<?php

namespace App\Http\Controllers;

use App\Models\LearningMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LearningMaterialController extends Controller
{
    public function index()
    {
        $materials = LearningMaterial::all();

        return view('learning_materials.index', compact('materials'));
    }

    public function create()
    {
        return view('learning_materials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course' => 'required|string',
            'file' => 'required|file|max:10240',
        ]);

        $filePath = $request->file('file')->store(
            'learning_materials',
            'public'
        );

        LearningMaterial::create([
            'title' => $request->title,
            'description' => $request->description,
            'course' => $request->course,
            'file_path' => $filePath,
        ]);

        return redirect()->route('learning-materials.index')
            ->with('success', 'Learning material added successfully!');
    }

public function edit($id)
{
    $learningMaterial = LearningMaterial::findOrFail($id);

    return view('learning_materials.edit', compact('learningMaterial'));
}

    public function update(Request $request, $id)
    {
        $learningMaterial = LearningMaterial::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course' => 'required|string',
            'file' => 'nullable|file|max:10240',
        ]);

        $data = $request->only([
            'title',
            'description',
            'course'
        ]);

        if ($request->hasFile('file')) {

            if ($learningMaterial->file_path) {
                Storage::disk('public')->delete(
                    $learningMaterial->file_path
                );
            }

            $data['file_path'] = $request->file('file')
                ->store('learning_materials', 'public');
        }

        $learningMaterial->update($data);

        return redirect()->route('learning-materials.index')
            ->with('success', 'Learning material updated successfully!');
    }

    public function destroy($id)
    {
        $learningMaterial = LearningMaterial::findOrFail($id);

        if ($learningMaterial->file_path) {
            Storage::disk('public')->delete(
                $learningMaterial->file_path
            );
        }

        $learningMaterial->delete();

        return redirect()->route('learning-materials.index')
            ->with('success', 'Learning material deleted successfully!');
    }
}