
<x-layouts.app title="Register Student">

    <h1>Register New Student</h1>

    <p>Enter the student's details below.</p>

    <x-students.form
        :action="route('students.store')"
        buttonText="Register Student"
    />

</x-layouts.app>
