
@props([
    'course' => null,
    'action',
    'method' => 'POST',
    'buttonText' => 'Save Course',
])

<form action="{{ $action }}" method="POST">
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    <x-form-input
        name="name"
        label="Course Name"
        :value="$course?->name"
        required
    />

    <x-form-textarea
        name="description"
        label="Course Description"
        :value="$course?->description"
        rows="4"
        required
    />

    <x-form-input
        name="duration_weeks"
        label="Duration (Weeks)"
        type="number"
        :value="$course?->duration_weeks"
        min="1"
        required
    />

    <x-form-input
        name="fee"
        label="Course Fee"
        type="number"
        :value="$course?->fee"
        min="0"
        step="0.01"
        required
    />

    <div class="mb-4">
        <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-1">
            Difficulty
        </label>

        <select
            name="difficulty"
            id="difficulty"
            class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none @error('difficulty') border-red-500 @enderror"
            required
        >
            <option value="">Select Difficulty</option>

            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                <option
                    value="{{ $level }}"
                    @selected(old('difficulty', $course?->difficulty) === $level)
                >
                    {{ $level }}
                </option>
            @endforeach
        </select>

        @error('difficulty')
            <small class="block mt-1 text-sm text-red-600">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-6">
        <label class="flex items-center gap-2 text-sm text-gray-700">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                @checked(old('is_active', $course?->is_active ?? true))
            >
            Active Course
        </label>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md font-medium transition cursor-pointer"
        >
            {{ $buttonText }}
        </button>

        <a
            href="{{ route('courses.index') }}"
            class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded-md font-medium text-center transition"
        >
            Cancel
        </a>
    </div>
</form>
