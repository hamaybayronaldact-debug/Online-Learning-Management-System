<x-app-layout>
    <div style="background:#f4f7fb; min-height:100vh; padding:35px;">

        <div style="max-width:1200px; margin:auto;">

            <h2 style="font-size:28px; font-weight:bold; color:#142d4e; margin-bottom:20px;">
                Student Submissions
            </h2>

            @if (session('success'))
                <div style="background:#dcfce7; color:#166534; padding:12px; border-radius:7px; margin-bottom:20px;">
                    {{ session('success') }}
                </div>
            @endif

            <div style="margin-bottom:20px;">
                <a href="{{ route('submissions.create') }}"
                   style="background:#1d4ed8; color:white; padding:12px 18px; border-radius:7px; text-decoration:none;">
                    + Add Submission
                </a>
            </div>

            <div style="background:white; padding:25px; border-radius:12px; overflow-x:auto;">

                <table style="width:100%; border-collapse:collapse;">

                    <thead>
                        <tr style="background:#eaf1fb; color:#142d4e;">
                            <th style="padding:12px; text-align:left;">Student Name</th>
                            <th style="padding:12px; text-align:left;">Assignment</th>
                            <th style="padding:12px; text-align:left;">Submission</th>
                            <th style="padding:12px; text-align:left;">File</th>
                            <th style="padding:12px; text-align:left;">Status</th>
                            <th style="padding:12px; text-align:left;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($submissions as $submission)
                            <tr style="border-bottom:1px solid #e2e8f0;">

                                <td style="padding:12px;">
                                    {{ $submission->student_name }}
                                </td>

                                <td style="padding:12px;">
                                    {{ $submission->assignment->title ?? 'N/A' }}
                                </td>

                                <td style="padding:12px;">
                                    {{ $submission->submission_text ?? 'No text' }}
                                </td>

                                <td style="padding:12px;">
                                    @if ($submission->file_path)
                                        <a href="{{ asset('storage/' . $submission->file_path) }}"
                                           target="_blank"
                                           style="color:#2563eb;">
                                            View File
                                        </a>
                                    @else
                                        No file
                                    @endif
                                </td>

                                <td style="padding:12px;">
                                    {{ $submission->status }}
                                </td>

                                <td style="padding:12px; white-space:nowrap;">
                                    <a href="{{ route('submissions.edit', $submission->id) }}"
                                       style="background:#2563eb; color:white; padding:7px 10px; border-radius:5px; text-decoration:none;">
                                        Edit
                                    </a>

                                    <form action="{{ route('submissions.destroy', $submission->id) }}"
                                          method="POST"
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Are you sure you want to delete this submission?')"
                                                style="background:#dc2626; color:white; padding:7px 10px; border:none; border-radius:5px; cursor:pointer;">
                                            Delete
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding:20px; text-align:center; color:#64748b;">
                                    No submissions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            <div style="margin-top:25px;">
                <a href="{{ route('dashboard') }}"
                   style="color:#2563eb; text-decoration:none;">
                    ← Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</x-app-layout>