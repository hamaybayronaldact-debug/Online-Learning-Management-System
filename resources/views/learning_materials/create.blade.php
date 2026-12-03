<x-app-layout>
    <div style="background:#f4f7fb; min-height:100vh; padding:35px;">
        <div style="max-width:800px; margin:auto; background:white; padding:30px; border-radius:12px;">

            <h2 style="font-size:25px; font-weight:bold; color:#142d4e; margin-bottom:25px;">
                Add Learning Material
            </h2>

            @if ($errors->any())
                <div style="background:#fee2e2; color:#b91c1c; padding:12px; margin-bottom:20px; border-radius:7px;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('learning-materials.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;" required>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Description</label>
                    <textarea name="description" rows="4"
                              style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;">{{ old('description') }}</textarea>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Course</label>
                    <select name="course" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;" required>
                        <option value="">Select Course</option>
                        <option value="ACT">ACT</option>
                        <option value="BSCS">BSCS</option>
                        <option value="BSIT">BSIT</option>
                    </select>
                </div>

                <div style="margin-bottom:25px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Upload File</label>
                    <input type="file" name="file" required
                           style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;">
                    <small style="color:#64748b;">Maximum file size: 10 MB.</small>
                </div>

                <button type="submit"
                        style="background:#1d4ed8; color:white; padding:12px 20px; border:none; border-radius:7px; font-weight:bold; cursor:pointer;">
                    Save Learning Material
                </button>

                <a href="{{ route('learning-materials.index') }}"
                   style="background:#64748b; color:white; padding:12px 20px; border-radius:7px; text-decoration:none; margin-left:8px;">
                    Cancel
                </a>
            </form>
        </div>
    </div>
</x-app-layout>