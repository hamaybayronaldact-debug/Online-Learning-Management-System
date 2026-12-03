<x-app-layout>
    <div style="background:#f4f7fb; min-height:100vh; padding:35px;">

        <div style="max-width:1200px; margin:auto; background:white; padding:30px; border-radius:12px;">

            <!-- Header -->
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">

                <h2 style="font-size:25px; font-weight:bold; color:#142d4e;">
                    Teachers Management
                </h2>

                <a href="{{ route('teachers.create') }}"
                   style="background:#1d4ed8; color:white; padding:12px 20px; border-radius:7px; text-decoration:none; font-weight:bold;">
                    + Add Teacher
                </a>

            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div style="background:#dcfce7; color:#166534; padding:12px; border-radius:7px; margin-bottom:20px;">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Teachers Table -->
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse;">

                    <thead>
                        <tr style="background:#eaf0f7; color:#142d4e;">
                            <th style="border:1px solid #dce5ef; padding:12px;">Teacher ID</th>
                            <th style="border:1px solid #dce5ef; padding:12px;">First Name</th>
                            <th style="border:1px solid #dce5ef; padding:12px;">Last Name</th>
                            <th style="border:1px solid #dce5ef; padding:12px;">Email</th>
                            <th style="border:1px solid #dce5ef; padding:12px;">Department</th>
                            <th style="border:1px solid #dce5ef; padding:12px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($teachers as $teacher)
                            <tr>
                                <td style="border:1px solid #dce5ef; padding:12px;">
                                    {{ $teacher->teacher_id }}
                                </td>

                                <td style="border:1px solid #dce5ef; padding:12px;">
                                    {{ $teacher->first_name }}
                                </td>

                                <td style="border:1px solid #dce5ef; padding:12px;">
                                    {{ $teacher->last_name }}
                                </td>

                                <td style="border:1px solid #dce5ef; padding:12px;">
                                    {{ $teacher->email }}
                                </td>

                                <td style="border:1px solid #dce5ef; padding:12px;">
                                    {{ $teacher->department }}
                                </td>

                                <td style="border:1px solid #dce5ef; padding:12px; white-space:nowrap;">

                                    <a href="{{ route('teachers.edit', $teacher->id) }}"
                                       style="color:#1d4ed8; text-decoration:none; font-weight:bold;">
                                        Edit
                                    </a>

                                    <form action="{{ route('teachers.destroy', $teacher->id) }}"
                                          method="POST"
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Are you sure you want to delete this teacher?')"
                                                style="color:#dc2626; background:none; border:none; margin-left:10px; cursor:pointer; font-weight:bold;">
                                            Delete
                                        </button>
                                    </form>

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" style="border:1px solid #dce5ef; padding:20px; text-align:center; color:#64748b;">
                                    No teachers found. Click Add Teacher to create your first teacher record.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <!-- Back Button -->
            <div style="margin-top:25px;">
                <a href="{{ route('dashboard') }}"
                   style="color:#1d4ed8; text-decoration:none; font-weight:bold;">
                    ← Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</x-app-layout>