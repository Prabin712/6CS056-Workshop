<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>

    <h1>Edit Course</h1>

    <a href="{{ route('courses.index') }}">Back to Courses</a>

    <br><br>

    <form action="{{ route('courses.update', $course->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Course Name:</label><br>
        <input type="text" name="name" value="{{ old('name', $course->name) }}">
        @error('name')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Description:</label><br>
        <textarea name="description">{{ old('description', $course->description) }}</textarea>
        @error('description')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Duration (Weeks):</label><br>
        <input type="number" name="duration_weeks" value="{{ old('duration_weeks', $course->duration_weeks) }}">
        @error('duration_weeks')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Course Fee:</label><br>
        <input type="number" name="fee" step="0.01" value="{{ old('fee', $course->fee) }}">
        @error('fee')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Difficulty:</label><br>
        <select name="difficulty">
            <option value="Easy" {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>
            <option value="Medium" {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Hard" {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>Hard</option>
        </select>
        @error('difficulty')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>
            <input
                type="checkbox"
                name="is_active"
                value="1"
                {{ old('is_active', $course->is_active) ? 'checked' : '' }}
            >
            Active Course
        </label>

        <br><br>

        <button type="submit">Update Course</button>

    </form>

</body>
</html>