
<x-layouts.app title="Edit Student">

    <h1>Edit Student</h1>

    <p>Update the student's information below.</p>

    <x-students.form
        :student="$student"
        :action="route('students.update', $student)"
        method="PUT"
        buttonText="Update Student"
    />

</x-layouts.app>
