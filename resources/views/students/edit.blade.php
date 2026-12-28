
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

    <h1>Edit Student Details</h1>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name:</label>
        <input type="text" name="name"
               value="{{ old('name', $student->name) }}" required>
        @error('name')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Email:</label>
        <input type="email" name="email"
               value="{{ old('email', $student->email) }}" required>
        @error('email')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone"
               value="{{ old('phone', $student->phone) }}" required>
        @error('phone')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Address:</label>
        <textarea name="address" required>{{ old('address', $student->address) }}</textarea>
        @error('address')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Date of Birth:</label>
        <input type="date" name="date_of_birth"
               value="{{ old('date_of_birth', $student->date_of_birth) }}" required>
        @error('date_of_birth')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Update Student</button>

    </form>

    <br>

    <a href="{{ route('students.index') }}">Back to Students</a>

</body>
</html>
