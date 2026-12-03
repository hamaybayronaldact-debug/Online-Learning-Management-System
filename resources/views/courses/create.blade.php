<x-app-layout>
    <div style="background:#f4f7fb; min-height:100vh; padding:35px 40px;">

        <div style="max-width:700px; margin:auto; background:white; padding:30px; border-radius:12px; box-shadow:0 3px 10px #00000010;">

            <h1 style="font-size:28px; font-weight:bold; color:#142d4e;">
                Add New Course
            </h1>

            <p style="color:#475569; margin-top:5px; margin-bottom:25px;">
                Enter the course information below.
            </p>

            <form action="{{ route('courses.store') }}" method="POST">
                @csrf

                <div style="margin-bottom:20px;">
                    <label style="display:block; font-weight:bold; color:#334155; margin-bottom:8px;">
                        Course Code
                    </label>
                    <input type="text" name="course_code"
                           value="{{ old('course_code') }}"
                           placeholder="Example: BSCS"
                           required
                           style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:7px; color:#142d4e;">
                    @error('course_code')
                        <p style="color:#dc2626; margin-top:5px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block; font-weight:bold; color:#334155; margin-bottom:8px;">
                        Course Name
                    </label>
                    <input type="text" name="course_name"
                           value="{{ old('course_name') }}"
                           placeholder="Example: Bachelor of Science in Computer Science"
                           required
                           style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:7px; color:#142d4e;">
                    @error('course_name')
                        <p style="color:#dc2626; margin-top:5px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom:25px;">
                    <label style="display:block; font-weight:bold; color:#334155; margin-bottom:8px;">
                        Description
                    </label>
                    <textarea name="description" rows="4"
                              placeholder="Enter course description"
                              style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:7px; color:#142d4e;">{{ old('description') }}</textarea>
                    @error('description')
                        <p style="color:#dc2626; margin-top:5px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit"
                            style="background:#1d4ed8; color:white; padding:12px 22px; border-radius:7px; font-weight:bold;">
                        Save Course
                    </button>

                    <a href="{{ route('courses.index') }}"
                       style="background:#e2e8f0; color:#334155; padding:12px 22px; border-radius:7px; text-decoration:none;">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>