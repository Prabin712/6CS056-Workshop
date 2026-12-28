
<x-layouts.app title="Create Course">

    <h1>Create New Course</h1>

    <p>Enter the course details below.</p>

    <x-courses.form
        :action="route('courses.store')"
        buttonText="Create Course"
    />

</x-layouts.app>

