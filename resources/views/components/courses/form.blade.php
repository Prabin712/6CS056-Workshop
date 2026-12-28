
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

    <div class="form-group">
        <label for="difficulty">Difficulty</label>

        <select
            name="difficulty"
            id="difficulty"
            class="form-control"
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
            <small style="color: red;">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label>
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked(old('is_active', $course?->is_active ?? true))
            >
            Active Course
        </label>
    </div>

    <button type="submit" class="btn btn-primary">
        {{ $buttonText }}
    </button>

    <a href="{{ route('courses.index') }}" class="btn btn-secondary">
        Cancel
    </a>
</form>
