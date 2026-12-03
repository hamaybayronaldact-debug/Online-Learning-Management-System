<x-app-layout>
    <div style="background:#f4f7fb; min-height:100vh; padding:35px 40px;">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; flex-wrap:wrap; gap:15px;">
            <div>
                <h1 style="font-size:28px; font-weight:bold; color:#142d4e;">
                    Course Management
                </h1>
                <p style="color:#475569; margin-top:5px;">
                    Manage all available courses.
                </p>
            </div>

            <a href="{{ route('courses.create') }}"
               style="background:#1d4ed8; color:white; padding:12px 20px; border-radius:7px; text-decoration:none; font-weight:bold;">
                + Add Course
            </a>
        </div>

        @if(session('success'))
            <div style="background:#dcfce7; color:#166534; padding:15px; border-radius:8px; margin-bottom:20px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="background:white; border-radius:12px; padding:20px; overflow-x:auto; box-shadow:0 3px 10px #00000010;">

            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="background:#eaf0f8; color:#142d4e;">
                        <th style="padding:15px;">Course Code</th>
                        <th style="padding:15px;">Course Name</th>
                        <th style="padding:15px;">Description</th>
                        <th style="padding:15px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)
                        <tr style="border-bottom:1px solid #e2e8f0; color:#334155;">
                            <td style="padding:15px;">{{ $course->course_code }}</td>
                            <td style="padding:15px;">{{ $course->course_name }}</td>
                            <td style="padding:15px;">{{ $course->description ?? 'No description' }}</td>
                            <td style="padding:15px; white-space:nowrap;">
                                <a href="{{ route('courses.edit', $course->id) }}"
                                   style="color:#1d4ed8; font-weight:bold; text-decoration:none;">
                                    Edit
                                </a>

                                <form action="{{ route('courses.destroy', $course->id) }}"
                                      method="POST"
                                      style="display:inline; margin-left:10px;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this course?')"
                                            style="color:#dc2626; font-weight:bold;">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding:25px; text-align:center; color:#64748b;">
                                No courses found. Click Add Course to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <a href="/dashboard"
           style="display:inline-block; margin-top:25px; color:#1d4ed8; font-weight:bold; text-decoration:none;">
            ← Back to Dashboard
        </a>

    </div>
</x-app-layout>