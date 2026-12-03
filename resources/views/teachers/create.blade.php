<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h2 class="text-xl font-bold mb-6">Add New Teacher</h2>

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('teachers.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block mb-1">Teacher ID</label>
                        <input type="text" name="teacher_id"
                               value="{{ old('teacher_id') }}"
                               class="w-full border-gray-300 rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">First Name</label>
                        <input type="text" name="first_name"
                               value="{{ old('first_name') }}"
                               class="w-full border-gray-300 rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Last Name</label>
                        <input type="text" name="last_name"
                               value="{{ old('last_name') }}"
                               class="w-full border-gray-300 rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Email</label>
                        <input type="email" name="email"
                               value="{{ old('email') }}"
                               class="w-full border-gray-300 rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Department</label>
                        <input type="text" name="department"
                               value="{{ old('department') }}"
                               class="w-full border-gray-300 rounded" required>
                    </div>

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Save Teacher
                    </button>

                    <a href="{{ route('teachers.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded ml-2">
                        Cancel
                    </a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>