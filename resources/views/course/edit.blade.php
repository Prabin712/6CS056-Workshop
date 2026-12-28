
<x-layouts.app title="Edit Course">

    <div class="max-w-3xl mx-auto bg-white p-6 sm:p-8 rounded-lg shadow-md border border-gray-200">

        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Edit Course
        </h1>

        <p class="text-gray-500 mb-6">
            Update the course information below.
        </p>

        <x-courses.form
            :course="$course"
            :action="route('courses.update', $course)"
            method="PUT"
            buttonText="Update Course"
        />

    </div>

</x-layouts.app>
