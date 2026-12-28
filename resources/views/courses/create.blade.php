<!DOCTYPE html>
<html>
<head>
    <title>Add New Course</title>
</head>
<body>

    <h1>Register New Course</h1>

    <a href="{{ route('courses.index') }}">Back to Courses</a>

    <br><br>

    <form action="{{ route('courses.store') }}" method="POST">

        @csrf

        <label>Course Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Description:</label><br>
        <textarea name="description">{{ old('description') }}</textarea>
        @error('description')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Duration (Weeks):</label><br>
        <input type="number" name="duration_weeks" value="{{ old('duration_weeks') }}">
        @error('duration_weeks')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Course Fee:</label><br>
        <input type="number" name="fee" step="0.01" value="{{ old('fee') }}">
        @error('fee')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Difficulty:</label><br>
        <select name="difficulty">
            <option value="">Select Difficulty</option>
            <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
            <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
        </select>
        @error('difficulty')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>
            <input type="checkbox" name="is_active" value="1" checked>
            Active Course
        </label>

        <br><br>

        <button type="submit">Save Course</button>

    </form>

</body>
</html>