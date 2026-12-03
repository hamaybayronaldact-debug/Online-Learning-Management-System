<x-app-layout>
    <div style="background:#f4f7fb; min-height:100vh; padding:35px;">
        <div style="max-width:800px; margin:auto; background:white; padding:30px; border-radius:12px;">

            <h2 style="font-size:25px; font-weight:bold; color:#142d4e; margin-bottom:25px;">
                Edit Learning Material
            </h2>

            @if ($errors->any())
                <div style="background:#fee2e2; color:#b91c1c; padding:12px; margin-bottom:20px; border-radius:7px;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('learning-materials.update', $learningMaterial->id) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Title</label>
                    <input type="text" name="title"
                           value="{{ old('title', $learningMaterial->title) }}"
                           style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;"
                           required>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Description</label>
                    <textarea name="description" rows="4"
                              style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;">{{ old('description', $learningMaterial->description) }}</textarea>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Course</label>
                    <select name="course"
                            style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;"
                            required>
                        <option value="ACT" {{ old('course', $learningMaterial->course) == 'ACT' ? 'selected' : '' }}>ACT</option>
                        <option value="BSCS" {{ old('course', $learningMaterial->course) == 'BSCS' ? 'selected' : '' }}>BSCS</option>
                        <option value="BSIT" {{ old('course', $learningMaterial->course) == 'BSIT' ? 'selected' : '' }}>BSIT</option>
                    </select>
                </div>

                <div style="margin-bottom:25px;">
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Replace File (Optional)</label>
                    <input type="file" name="file"
                           style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px;">
                    <small style="color:#64748b;">
                        Current file: {{ basename($learningMaterial->file_path) }}. Leave blank to keep it.
                    </small>
                </div>

                <button type="submit"
                        style="background:#1d4ed8; color:white; padding:12px 20px; border:none; border-radius:7px; font-weight:bold; cursor:pointer;">
                    Update Learning Material
                </button>

                <a href="{{ route('learning-materials.index') }}"
                   style="background:#64748b; color:white; padding:12px 20px; border-radius:7px; text-decoration:none; margin-left:8px;">
                    Cancel
                </a>
            </form>
        </div>
    </div>
</x-app-layout>