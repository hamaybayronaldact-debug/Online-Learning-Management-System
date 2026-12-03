<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function index()
    {
        $submissions = Submission::with('assignment')->latest()->get();

        return view('submissions.index', compact('submissions'));
    }

    public function create()
    {
        $assignments = Assignment::all();

        return view('submissions.create', compact('assignments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'student_name' => 'required|string|max:255',
            'submission_text' => 'nullable|string',
            'file' => 'nullable|file|max:10240',
        ]);

        $data = $request->only([
            'assignment_id',
            'student_name',
            'submission_text'
        ]);

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')
                ->store('submissions', 'public');
        }

        Submission::create($data);

        return redirect()->route('submissions.index')
            ->with('success', 'Submission added successfully!');
    }

    public function edit($id)
    {
        $submission = Submission::findOrFail($id);
        $assignments = Assignment::all();

        return view('submissions.edit', compact('submission', 'assignments'));
    }

    public function update(Request $request, $id)
    {
        $submission = Submission::findOrFail($id);

        $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'student_name' => 'required|string|max:255',
            'submission_text' => 'nullable|string',
            'file' => 'nullable|file|max:10240',
        ]);

        $data = $request->only([
            'assignment_id',
            'student_name',
            'submission_text'
        ]);

        if ($request->hasFile('file')) {
            if ($submission->file_path) {
                Storage::disk('public')->delete($submission->file_path);
            }

            $data['file_path'] = $request->file('file')
                ->store('submissions', 'public');
        }

        $submission->update($data);

        return redirect()->route('submissions.index')
            ->with('success', 'Submission updated successfully!');
    }

    public function destroy($id)
    {
        $submission = Submission::findOrFail($id);

        if ($submission->file_path) {
            Storage::disk('public')->delete($submission->file_path);
        }

        $submission->delete();

        return redirect()->route('submissions.index')
            ->with('success', 'Submission deleted successfully!');
    }
}