<x-app-layout>
    <div style="background:#f4f7fb; min-height:100vh; padding:35px;">
        <div style="max-width:800px; margin:auto; background:white; padding:30px; border-radius:12px;">

            <h2 style="font-size:25px; font-weight:bold; color:#142d4e; margin-bottom:25px;">
                Edit Student Submission
            </h2>

            @if ($errors->any())
                <div style="background:#fee2e2; color:#b91c1c; padding:12px; margin-bottom:20px; border-radius:7px;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('submissions.update', $submission->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Student Name</label>
                    <input type="text" name="student_name"
                           value="{{ old('student_name', $submission->student_name) }}"
                           style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;"
                           required>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Assignment</label>
                    <select name="assignment_id"
                            style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;"
                            required>
                        @foreach ($assignments as $assignment)
                            <option value="{{ $assignment->id }}"
                                {{ old('assignment_id', $submission->assignment_id) == $assignment->id ? 'selected' : '' }}>
                                {{ $assignment->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Submission Text</label>
                    <textarea name="submission_text" rows="4"
                              style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;">{{ old('submission_text', $submission->submission_text) }}</textarea>
                </div>

                <div style="margin-bottom:25px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Replace File (Optional)</label>
                    <input type="file" name="file"
                           style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;">

                    <small style="color:#64748b;">
                        Current file: {{ $submission->file_path ? basename($submission->file_path) : 'No file uploaded' }}. Leave blank to keep the current file.
                    </small>
                </div>

                <button type="submit"
                        style="background:#1d4ed8; color:white; padding:12px 20px; border:none; border-radius:7px; font-weight:bold; cursor:pointer;">
                    Update Submission
                </button>

                <a href="{{ route('submissions.index') }}"
                   style="background:#64748b; color:white; padding:12px 20px; border-radius:7px; text-decoration:none; margin-left:8px;">
                    Cancel
                </a>
            </form>
        </div>
    </div>
</x-app-layout>