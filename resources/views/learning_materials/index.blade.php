<x-app-layout>
    <div style="background:#f4f7fb; min-height:100vh; padding:35px;">
        <div style="max-width:1200px; margin:auto; background:white; padding:30px; border-radius:12px;">

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
                <h2 style="font-size:25px; font-weight:bold; color:#142d4e;">
                    Learning Materials Management
                </h2>

                <a href="{{ route('learning-materials.create') }}"
                   style="background:#1d4ed8; color:white; padding:12px 20px; border-radius:7px; text-decoration:none; font-weight:bold;">
                    + Add Learning Material
                </a>
            </div>

            @if(session('success'))
                <div style="background:#dcfce7; color:#166534; padding:12px; border-radius:7px; margin-bottom:20px;">
                    {{ session('success') }}
                </div>
            @endif

            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr style="background:#eaf0f7; color:#142d4e;">
                            <th style="border:1px solid #dce5ef; padding:12px;">Title</th>
                            <th style="border:1px solid #dce5ef; padding:12px;">Description</th>
                            <th style="border:1px solid #dce5ef; padding:12px;">Course</th>
                            <th style="border:1px solid #dce5ef; padding:12px;">File</th>
                            <th style="border:1px solid #dce5ef; padding:12px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($materials as $material)
                            <tr>
                                <td style="border:1px solid #dce5ef; padding:12px;">
                                    {{ $material->title }}
                                </td>

                                <td style="border:1px solid #dce5ef; padding:12px;">
                                    {{ $material->description }}
                                </td>

                                <td style="border:1px solid #dce5ef; padding:12px;">
                                    {{ $material->course }}
                                </td>

                                <td style="border:1px solid #dce5ef; padding:12px;">
                                    <a href="{{ asset('storage/' . $material->file_path) }}"
                                       target="_blank"
                                       style="color:#1d4ed8; font-weight:bold;">
                                        View File
                                    </a>
                                </td>

                                <td style="border:1px solid #dce5ef; padding:12px; white-space:nowrap;">
                                    <a href="{{ route('learning-materials.edit', $material->id) }}"
                                       style="color:#1d4ed8; font-weight:bold; text-decoration:none;">
                                        Edit
                                    </a>

                                    <form action="{{ route('learning-materials.destroy', $material->id) }}"
                                          method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Are you sure you want to delete this material?')"
                                                style="color:#dc2626; background:none; border:none; margin-left:10px; cursor:pointer; font-weight:bold;">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="border:1px solid #dce5ef; padding:20px; text-align:center;">
                                    No learning materials found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top:25px;">
                <a href="{{ route('dashboard') }}"
                   style="color:#1d4ed8; text-decoration:none; font-weight:bold;">
                    ← Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</x-app-layout>