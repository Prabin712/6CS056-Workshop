<!DOCTYPE html>
<html>
<head>
    <title>Register Student</title>
</head>
<body>

    <h1>Register New Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="{{ old('phone') }}" required>
        @error('phone')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Address:</label>
        <textarea name="address" required>{{ old('address') }}</textarea>
        @error('address')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Date of Birth:</label>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
        @error('date_of_birth')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Register Student</button>
    </form>

    <br>
    <a href="{{ route('students.index') }}">Back to Students</a>

</body>
</html>
