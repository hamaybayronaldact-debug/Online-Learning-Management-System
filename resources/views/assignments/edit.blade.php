<x-app-layout>
    <div style="background:#f4f7fb; min-height:100vh; padding:35px;">

        <div style="max-width:800px; margin:auto; background:white; padding:30px; border-radius:12px;">

            <h2 style="font-size:25px; font-weight:bold; color:#142d4e; margin-bottom:25px;">
                Edit Assignment
            </h2>

            @if ($errors->any())
                <div style="background:#fee2e2; color:#b91c1c; padding:12px; margin-bottom:20px; border-radius:7px;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('assignments.update', $assignment->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Assignment Title</label>
                    <input type="text" name="title"
                           value="{{ old('title', $assignment->title) }}"
                           style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;"
                           required>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Description</label>
                    <textarea name="description" rows="4"
                              style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;">{{ old('description', $assignment->description) }}</textarea>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Due Date</label>
                    <input type="date" name="due_date"
                           value="{{ old('due_date', $assignment->due_date) }}"
                           style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;"
                           required>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Due Time</label>
                    <input type="time" name="due_time"
                           value="{{ old('due_time', $assignment->due_time) }}"
                           style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;"
                           required>
                </div>

                <div style="margin-bottom:25px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Course</label>
                    <input type="text" name="course"
                           value="{{ old('course', $assignment->course) }}"
                           placeholder="Example: BSCS"
                           style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;"
                           required>
                </div>

                <button type="submit"
                        style="background:#1d4ed8; color:white; padding:12px 20px; border:none; border-radius:7px; font-weight:bold; cursor:pointer;">
                    Update Assignment
                </button>

                <a href="{{ route('assignments.index') }}"
                   style="background:#64748b; color:white; padding:12px 20px; border-radius:7px; text-decoration:none; margin-left:8px;">
                    Cancel
                </a>

            </form>
        </div>
    </div>
</x-app-layout>