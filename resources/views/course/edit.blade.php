
<x-layouts.app title="Edit Course">

    <h1>Edit Course</h1>

    <p>Update the course information below.</p>

    <x-courses.form
        :course="$course"
        :action="route('courses.update', $course)"
        method="PUT"
        buttonText="Update Course"
    />

</x-layouts.app>
